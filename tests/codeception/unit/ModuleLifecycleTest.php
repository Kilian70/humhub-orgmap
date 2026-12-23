<?php

namespace humhub\modules\orgmap\tests\codeception\unit;

use humhub\modules\orgmap\Module;
use humhub\modules\orgmap\models\Asset;
use humhub\modules\orgmap\services\AssetStorage;
use humhub\modules\orgmap\services\ConfirmedUninstall;
use humhub\modules\user\models\User;
use yii\web\ForbiddenHttpException;
use orgmap\OrgMapTestCase;
use Yii;
use yii\helpers\FileHelper;

class ModuleLifecycleTest extends OrgMapTestCase
{
    public function testConfirmedUninstallRemovesOrgMapData(): void
    {
        $this->assertIsolatedTestDatabase();
        $module = Yii::$app->getModule('orgmap');
        $node = $this->createNode('Uninstall fixture');
        $asset = new Asset(['title' => 'Test', 'type' => 'background', 'filename' => 'test.png']);
        $this->assertTrue($asset->save(false));
        $file = AssetStorage::put($asset, 'synthetic test image', 'test.png');
        $module->settings->set('uninstallTest', 'synthetic fixture');
        $identity = Yii::$app->user->identity;

        try {
            foreach ([[null, 'ORGMAP'], [User::findOne(1), 'wrong']] as [$user, $confirmation]) {
                Yii::$app->user->setIdentity($user);
                try {
                    ConfirmedUninstall::run($confirmation);
                    $this->fail('Uninstall must reject this request.');
                } catch (ForbiddenHttpException) {
                    $this->assertNotNull(\humhub\modules\orgmap\models\Node::findOne($node->id));
                    $this->assertTrue($file->getStore()->has());
                }
            }

            $this->assertTrue(Yii::$app->user->isAdmin());
            ConfirmedUninstall::run('ORGMAP');
            foreach (\humhub\modules\orgmap\helpers\TableNameHelper::TABLES as $table) {
                $this->assertNull(Yii::$app->db->schema->getTableSchema($table, true));
            }
            $this->assertNull(\humhub\modules\file\models\File::findOne($file->id));
            $this->assertFalse($file->getStore()->has());
            $this->assertFalse(\humhub\models\Setting::find()->where(['module_id' => 'orgmap'])->exists());
            $this->assertNull(\humhub\models\ModuleEnabled::findOne(['module_id' => 'orgmap']));
        } finally {
            Yii::$app->user->setIdentity($identity);
            $module->enable();
        }
    }

	public function testUpdateDisableAndReenablePreservesData(): void
	{
		$this->assertIsolatedTestDatabase();

		/** @var Module $module */
		$module = Yii::$app->getModule('orgmap');
		$this->assertInstanceOf(Module::class, $module);

		$originalWebroot = Yii::getAlias('@webroot');
		$tempWebroot = sys_get_temp_dir() . '/orgmap-lifecycle-' . bin2hex(random_bytes(6));
		$assetPath = $tempWebroot . '/uploads/orgmap/assets';
		FileHelper::createDirectory($assetPath);
		file_put_contents($assetPath . '/test.png', 'test');

		try {
			Yii::setAlias('@webroot', $tempWebroot);

			$module->update();
			$this->assertNotNull(Yii::$app->db->schema->getTableSchema('orgmap_node', true));
			$node = $this->createNode('Preserved across deactivation');

			$this->assertNotFalse($module->disable());
			Yii::$app->db->schema->refresh();
			$this->assertNotNull(Yii::$app->db->schema->getTableSchema(\humhub\modules\orgmap\models\Node::tableName(), true));
			$this->assertFileExists($assetPath . '/test.png');
            $this->assertSame('test', file_get_contents($assetPath . '/test.png'));
			$this->assertNotNull(\humhub\modules\orgmap\models\Node::findOne($node->id));

			$this->assertNotFalse($module->enable());
			Yii::$app->db->schema->refresh();
			$this->assertNotNull(Yii::$app->db->schema->getTableSchema('orgmap_node', true));
			$this->assertNotNull(\humhub\modules\orgmap\models\Node::findOne($node->id));
		} finally {
			Yii::setAlias('@webroot', $originalWebroot);
			if (is_dir($tempWebroot)) {
				FileHelper::removeDirectory($tempWebroot);
			}
		}
	}

	private function assertIsolatedTestDatabase(): void
	{
		$databaseName = (string) Yii::$app->db->createCommand('SELECT DATABASE()')->queryScalar();

		if ($databaseName === 'humhub_test') {
			return; // Official CI convention.
		}

		$explicitDatabase = getenv('ORGMAP_ISOLATED_CODECEPTION_DB')
			?: getenv('HUMHUB_TEST_DB_NAME');
		$this->assertMatchesRegularExpression(
			'/^(orgmap_test_codeception_(118|119)_[a-f0-9]{8}|humhub_auto_(118|119))$/',
			$databaseName
		);
		$this->assertSame(
			$explicitDatabase,
			$databaseName,
			'A separately named local database must match the explicit isolation marker.'
		);
	}
}
