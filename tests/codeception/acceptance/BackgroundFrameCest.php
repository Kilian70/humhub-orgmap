<?php

use humhub\libs\BasePermission;
use humhub\modules\orgmap\models\Asset;
use humhub\modules\orgmap\models\Node;
use humhub\modules\orgmap\permissions\ManageOrgMap;
use humhub\modules\orgmap\permissions\ViewOrgMap;
use humhub\modules\orgmap\services\AssetStorage;
use humhub\modules\user\components\PermissionManager;
use humhub\modules\user\models\Group;
use PHPUnit\Framework\Assert;

class BackgroundFrameCest
{
    public function fitsSquareAndWideBackgrounds(\orgmap\AcceptanceTester $I): void
    {
        $permissions = new PermissionManager();
        foreach (Group::find()->where(['is_admin_group' => 1])->all() as $group) {
            foreach ([ManageOrgMap::class, ViewOrgMap::class] as $permission) {
                $permissions->setGroupState($group->id, $permission, BasePermission::STATE_ALLOW);
            }
        }
        $settings = Yii::$app->getModule('orgmap')->settings;
        $settings->set('workspaceSize', 'background');
        $I->amAdmin();

        foreach ([[1200, 1200], [1600, 900]] as [$width, $height]) {
            $asset = new Asset(['title' => 'Test background', 'filename' => 'test.png', 'type' => 'background']);
            Assert::assertTrue($asset->save(false));
            $image = imagecreatetruecolor($width, $height);
            ob_start();
            imagepng($image);
            $file = AssetStorage::put($asset, ob_get_clean(), 'test.png');
            $asset->updateAttributes(['file_guid' => $file->guid]);
            $background = new Node([
                'title' => 'Test background', 'type' => 'organ', 'shape' => 'rectangle',
                'is_background' => 1, 'visible' => 1, 'pos_x' => $width / 2, 'pos_y' => $height / 2,
                'width' => $width, 'height' => $height,
                'image_source' => 'asset', 'asset_id' => $asset->id, 'display_mode' => 'image',
            ]);
            Assert::assertTrue($background->save(false));

            try {
                foreach ([[1440, 1000, 24], [390, 844, 12]] as [$windowWidth, $windowHeight, $padding]) {
                    $I->resizeWindow($windowWidth, $windowHeight);
                    $I->amOnPage('/orgmap/map/index');
                    foreach (['map', 'split'] as $mode) {
                        $I->click('.orgmap-view-btn[data-view="' . $mode . '"]');
                        $I->waitForJS('return document.querySelector(".orgmap-scroll--background-fit") !== null', 10);
                        $I->waitForJS(sprintf(<<<'JS'
const frame = document.querySelector('.orgmap-scroll');
const rect = frame.getBoundingClientRect();
const column = frame.parentElement.getBoundingClientRect();
const image = frame.querySelector('.org-node-is-background').getBoundingClientRect();
const nav = document.querySelector('.orgmap-sidebar').getBoundingClientRect();
const padding = %d;
const ratio = %f;
const stacked = %s;
return Math.abs(image.width / image.height - ratio) < 0.01
    && Math.abs(image.left - rect.left - padding) < 2
    && Math.abs(rect.right - image.right - padding) < 2
    && Math.abs(image.top - rect.top - padding) < 2
    && Math.abs(rect.bottom - image.bottom - padding) < 2
    && Math.abs((rect.left + rect.right) - (column.left + column.right)) < 2
    && rect.width <= column.width + 1 && rect.height <= window.innerHeight
    && (!stacked || rect.top >= nav.bottom);
JS, $padding, $width / $height, $padding === 12 && $mode === 'split' ? 'true' : 'false'), 10);
                        $I->makeScreenshot("orgmap-frame-$width-$windowWidth-$mode");
                    }
                    $I->wait(1); // Let delayed view-switch fits finish before testing camera input.
                    $before = $I->executeJS('return window.orgmapView.zoom');
                    $I->click('#zoom-in');
                    Assert::assertGreaterThan($before, $I->executeJS('return window.orgmapView.zoom'));
                    $I->click('#zoom-out');
                    Assert::assertEqualsWithDelta($before, $I->executeJS('return window.orgmapView.zoom'), 0.001);
                    $I->executeJS(<<<'JS'
const wrapper = document.querySelector('.orgmap-wrapper');
wrapper.dispatchEvent(new MouseEvent('mousedown', {bubbles: true, clientX: 100, clientY: 100}));
document.dispatchEvent(new MouseEvent('mousemove', {bubbles: true, clientX: 130, clientY: 120}));
document.dispatchEvent(new MouseEvent('mouseup', {bubbles: true}));
JS);
                    Assert::assertEqualsWithDelta($padding + 30, $I->executeJS('return window.orgmapView.panX'), 1);
                    if ($padding === 24 && $I->executeJS('return document.fullscreenEnabled')) {
                        $this->checkFullscreen($I);
                    }
                }
                $I->amOnPage('/orgmap/map/index?edit=1');
                $I->waitForElementVisible('.orgmap-wrapper[data-edit-mode="1"]');
                Assert::assertFalse($I->executeJS('return document.querySelector(".orgmap-scroll").classList.contains("orgmap-scroll--background-fit")'));
                $background->refresh();
                Assert::assertEquals([$width / 2, $height / 2], [$background->pos_x, $background->pos_y]);
            } finally {
                $background->delete();
                $file->delete();
                $asset->delete();
            }
        }
    }
    private function checkFullscreen(\orgmap\AcceptanceTester $I): void
    {
        $I->executeJS(<<<'JS'
const probe = document.createElement('button');
probe.id = 'orgmap-fullscreen-probe';
probe.type = 'button';
probe.textContent = 'Test native fullscreen';
document.querySelector('#orgmap-fullscreen').after(probe);
probe.addEventListener('click', async () => {
    probe.dataset.clicked = 'true';
    try {
        await document.querySelector('.orgmap-layout').closest('.container').requestFullscreen();
        await document.exitFullscreen();
        probe.dataset.result = 'supported';
    } catch (error) {
        probe.dataset.result = error.name + ': ' + error.message;
    }
}, {once: true});
JS);
        $I->pressKey('#orgmap-fullscreen-probe', \Facebook\WebDriver\WebDriverKeys::ENTER);
        $I->executeJS(<<<'JS'
const probe = document.querySelector('#orgmap-fullscreen-probe');
setTimeout(() => {
    if (!probe.dataset.result) {
        probe.dataset.result = probe.dataset.clicked
            ? 'Browser fullscreen request or exit did not settle'
            : 'WebDriver did not activate the fullscreen probe';
    }
}, 2000);
JS);
        $I->waitForJS('return Boolean(document.querySelector("#orgmap-fullscreen-probe").dataset.result)', 10);
        $result = $I->executeJS(<<<'JS'
const probe = document.querySelector('#orgmap-fullscreen-probe');
const result = probe.dataset.result;
probe.remove();
return result;
JS);
        if ($result !== 'supported') {
            // Test the application's calls and UI when the browser rejects native fullscreen.
            fwrite(STDOUT, "\nNative fullscreen unavailable in this browser session: " . $result . "\n");
            $I->executeJS(<<<'JS'
const layout = document.querySelector('.orgmap-layout').closest('.container');
let fullscreenElement = null;
Object.defineProperty(document, 'fullscreenElement', {get: () => fullscreenElement});
const changeFullscreen = (element) => {
    fullscreenElement = element;
    document.dispatchEvent(new Event('fullscreenchange'));
    return Promise.resolve();
};
layout.requestFullscreen = () => changeFullscreen(layout);
document.exitFullscreen = () => changeFullscreen(null);
JS);
        }

        $this->activateFullscreenButton($I, $result === 'supported');
        $I->waitForJS(<<<'JS'
return document.fullscreenElement === document.querySelector('.orgmap-layout').closest('.container')
    && document.querySelector('#orgmap-fullscreen').getAttribute('aria-pressed') === 'true';
JS, 10);
        $this->activateFullscreenButton($I, $result === 'supported');
        $I->waitForJS(<<<'JS'
return !document.fullscreenElement
    && document.querySelector('#orgmap-fullscreen').getAttribute('aria-pressed') === 'false';
JS, 10);
    }

    private function activateFullscreenButton(\orgmap\AcceptanceTester $I, bool $native): void
    {
        if ($native) {
            $I->pressKey('#orgmap-fullscreen', \Facebook\WebDriver\WebDriverKeys::ENTER);
            return;
        }
        $I->executeJS('document.querySelector("#orgmap-fullscreen").click()');
    }

}
