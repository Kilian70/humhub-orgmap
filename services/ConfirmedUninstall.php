<?php

namespace humhub\modules\orgmap\services;

use humhub\models\Setting;
use humhub\modules\content\models\ContentContainerDefaultPermission;
use humhub\modules\content\models\ContentContainerPermission;
use humhub\modules\content\models\ContentContainerSetting;
use humhub\modules\file\models\File;
use humhub\modules\orgmap\helpers\TableNameHelper;
use humhub\modules\orgmap\models\Asset;
use humhub\modules\user\models\GroupPermission;
use RuntimeException;
use Yii;
use yii\helpers\FileHelper;
use yii\web\ForbiddenHttpException;

final class ConfirmedUninstall
{
    public const CONFIRMATION = 'ORGMAP';

    public static function run(string $confirmation): void
    {
        if (!Yii::$app->user->isAdmin() || $confirmation !== self::CONFIRMATION) {
            throw new ForbiddenHttpException();
        }

        $module = Yii::$app->getModule('orgmap');
        $db = Yii::$app->db;
        $tables = [];
        foreach (['orgmap_connection', 'orgmap_node', 'orgmap_organ', 'orgmap_asset'] as $name) {
            $tables[] = TableNameHelper::resolve($name, $db);
        }

        $archive = LegacyAssetImport::archivePath();
        $standardArchive = Yii::getAlias('@app/orgmap-legacy-assets');
        $root = Yii::getAlias('@root', false) ?: Yii::getAlias('@webroot');
        $directories = [$standardArchive, $root . '/uploads/orgmap/assets'];
        if ($archive !== $standardArchive) {
            throw new RuntimeException('OrgMap uses a custom archive path. Resolve it before uninstalling.');
        }
        foreach ($directories as $directory) {
            if ((file_exists($directory) || is_link($directory))
                && (!is_dir($directory) || realpath($directory) !== $directory)) {
                throw new RuntimeException('Unsafe OrgMap storage path. Uninstall stopped.');
            }
        }

        $versions = [];
        foreach (['/migrations/m*.php', '/migrations/legacy/m*.php'] as $pattern) {
            foreach (glob($module->getBasePath() . $pattern) as $file) {
                $versions[] = basename($file, '.php');
            }
        }

        $files = File::find()->where(['object_model' => Asset::class])->orderBy('id');
        foreach ($files->each() as $file) {
            if (!$file->delete()) {
                throw new RuntimeException('An OrgMap file could not be deleted.');
            }
        }
        foreach ($directories as $directory) {
            if (is_dir($directory)) {
                FileHelper::removeDirectory($directory, ['traverseSymlinks' => false]);
                if (is_dir($directory)) {
                    throw new RuntimeException('An OrgMap storage directory could not be deleted.');
                }
            }
        }
        foreach ($tables as $table) {
            if ($db->schema->getTableSchema($table, true) !== null) {
                $db->createCommand()->dropTable($table)->execute();
                $db->schema->refreshTableSchema($table);
            }
        }

        $db->transaction(static function () use ($db, $versions): void {
            foreach ([Setting::class, ContentContainerSetting::class, GroupPermission::class,
                ContentContainerPermission::class, ContentContainerDefaultPermission::class] as $model) {
                $model::deleteAll(['module_id' => 'orgmap']);
            }
            $db->createCommand()->delete('{{%migration}}', ['version' => $versions])->execute();
        });
        Yii::$app->cache->flush();
        $module->disable();
    }
}
