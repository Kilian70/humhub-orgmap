<?php

use humhub\libs\BasePermission;
use humhub\modules\orgmap\permissions\ManageOrgMap;
use humhub\modules\user\components\PermissionManager;
use humhub\modules\user\models\Group;
use PHPUnit\Framework\Assert;

class BackgroundGuidanceCest
{
    // The form allows eight seconds before reporting an unresponsive image URL.
    private const IMAGE_ERROR_WAIT_SECONDS = 15;

    public function testExternalImageLoadingAndAspectLock(\orgmap\AcceptanceTester $I): void
    {
        $pm = new PermissionManager();
        foreach (Group::find()->where(['is_admin_group' => 1])->all() as $group) {
            $pm->setGroupState($group->id, ManageOrgMap::class, BasePermission::STATE_ALLOW);
        }
        $I->amAdmin();
        $I->amOnPage('/orgmap/admin/create');
        $I->waitForElementVisible('#node-title', 15);
        $I->selectOption('#node-image_source', 'custom');
        $this->clickVisible($I, 'label[for="node-is_background"]');
        Assert::assertTrue($I->executeJS(<<<'JS'
const input = document.querySelector('#node-custom_image');
input.value = location.origin + '/orgmap-tests-missing-background.png';
input.dispatchEvent(new Event('change', {bubbles: true}));
return document.querySelector('#orgmap-save-node').disabled
    && document.querySelector('#orgmap-image-load-status').textContent.length > 0;
JS));
        $I->waitForJS(
            'return document.querySelector("#orgmap-image-load-status").classList.contains("text-danger")'
                . ' && !document.querySelector("#orgmap-save-node").disabled',
            self::IMAGE_ERROR_WAIT_SECONDS
        );
        $this->clickVisible($I, '#orgmap-geometry summary');
        $I->fillField('#node-width', '800');
        $I->fillField('#node-height', '400');
        $this->clickVisible($I, '#orgmap-aspect-lock');
        $I->fillField('#node-width', '600');
        Assert::assertSame('300', $I->grabValueFrom('#node-height'));
        $I->fillField('#node-height', '350');
        Assert::assertSame('700', $I->grabValueFrom('#node-width'));
        $this->clickVisible($I, '#orgmap-aspect-lock');
        $I->fillField('#node-width', '500');
        Assert::assertSame('350', $I->grabValueFrom('#node-height'));
    }

    public function testHiddenImageAndClippedPositionCanBeCorrectedExplicitly(\orgmap\AcceptanceTester $I): void
    {
        $pm = new PermissionManager();
        foreach (Group::find()->where(['is_admin_group' => 1])->all() as $group) {
            $pm->setGroupState($group->id, ManageOrgMap::class, BasePermission::STATE_ALLOW);
        }
        $I->amAdmin();
        $I->amOnPage('/orgmap/admin/create');
        $I->waitForElementVisible('#node-title', 15);
        $I->selectOption('#node-image_source', 'custom');
        $I->fillField('#node-custom_image', 'https://example.com/background.png');
        $I->selectOption('#node-display_mode', 'color');
        $I->waitForElementVisible('#orgmap-image-warning');
        Assert::assertSame('color', $I->grabValueFrom('#node-display_mode'));
        $I->scrollTo('#orgmap-image-warning', 0, -120);
        $I->makeScreenshot('orgmap-hidden-image-warning');
        $this->clickVisible($I, '#orgmap-show-image');
        Assert::assertSame('image', $I->grabValueFrom('#node-display_mode'));
        $I->dontSeeElement('#orgmap-image-warning');
        $I->selectOption('#node-display_mode', 'mixed');
        $I->dontSeeElement('#orgmap-image-warning');
        $I->fillField('#node-custom_image', '');
        $I->selectOption('#node-display_mode', 'color');
        $I->dontSeeElement('#orgmap-image-warning');

        $I->fillField('#node-pos_x', '-50');
        $I->fillField('#node-pos_y', '0');
        $I->waitForElementVisible('#orgmap-position-warning');
        Assert::assertSame('-50', $I->grabValueFrom('#node-pos_x'));
        $this->clickVisible($I, '#center-node');
        $I->dontSeeElement('#orgmap-position-warning');
        $I->fillField('#node-pos_x', '');
        $I->waitForElementVisible('#orgmap-position-warning');
        $this->clickVisible($I, '#center-node');
        $I->dontSeeElement('#orgmap-position-warning');
        $this->clickVisible($I, 'label[for="node-is_background"]');
        $I->seeElement('#orgmap-background-help');
        $I->waitForJS('return !document.querySelector("#orgmap-geometry").open');
        $this->clickVisible($I, '#orgmap-geometry summary');
        Assert::assertTrue($I->executeJS('return document.querySelector("#node-pos_x").readOnly && document.querySelector("#node-pos_y").readOnly'));
        Assert::assertFalse($I->executeJS('return document.querySelector("#node-width").readOnly || document.querySelector("#node-height").readOnly'));
        $I->dontSeeElement('#orgmap-position-warning');
        $I->makeScreenshot('orgmap-background-guidance');

        $I->fillField('#node-title', 'Automatic background geometry fixture');
        $I->executeJS('document.querySelector("#node-width").value = 800; document.querySelector("#node-height").value = 400');
        $this->clickVisible($I, 'button[type="submit"]');
        $I->waitForJS('return location.pathname.includes("/orgmap/admin/index")', 10);
        $node = \humhub\modules\orgmap\models\Node::findOne(['title' => 'Automatic background geometry fixture']);
        Assert::assertNotNull($node);
        Assert::assertEquals([400, 200, 800, 400], [$node->pos_x, $node->pos_y, $node->width, $node->height]);
        $I->amOnPage('/orgmap/admin/update?id=' . $node->id);
        $I->waitForElementVisible('#node-title');
        $this->clickVisible($I, '#orgmap-geometry summary');
        $I->fillField('#node-width', '700');
        $I->executeJS('document.querySelector("#node-pos_x").value = 999');
        $this->clickVisible($I, 'button[type="submit"]');
        $I->waitForJS('return location.pathname.includes("/orgmap/admin/index")', 10);
        Assert::assertTrue($node->refresh());
        Assert::assertEquals([400, 200, 700, 400], [$node->pos_x, $node->pos_y, $node->width, $node->height]);
        $this->checkReplacementImage($I, $node);
        $node->delete();
    }

    private function checkReplacementImage(\orgmap\AcceptanceTester $I, \humhub\modules\orgmap\models\Node $node): void
    {
        $name = 'orgmap-replacement-' . bin2hex(random_bytes(8)) . '.png';
        $path = Yii::getAlias('@webroot') . '/' . $name;
        Assert::assertTrue(imagepng(imagecreatetruecolor(600, 600), $path));
        try {
            $I->amOnPage('/orgmap/admin/update?id=' . $node->id);
            $I->waitForElementVisible('#node-title');
            // Yii's URL validator requires a dotted host, even for a local fixture.
            $origin = $I->executeJS(<<<'JS'
const url = new URL(location.origin);
if (url.hostname === 'localhost') {
    url.hostname = '127.0.0.1';
}
return url.origin;
JS);
            $I->fillField('#node-custom_image', $origin . '/missing-' . $name);
            $this->clickVisible($I, '#orgmap-check-background');
            $I->waitForJS(
                'return document.querySelector("#orgmap-image-load-status").classList.contains("text-danger")',
                self::IMAGE_ERROR_WAIT_SECONDS
            );
            $url = $origin . '/' . $name;
            $I->fillField('#node-custom_image', $url);
            $this->clickVisible($I, '#orgmap-check-background');
            $I->waitForElementVisible('#orgmap-apply-background-size');
            $I->see('1:1', '#orgmap-image-load-status');
            Assert::assertSame('700', $I->executeJS('return document.querySelector("#node-width").value'));
            $this->clickVisible($I, '#orgmap-apply-background-size');
            Assert::assertSame('400', $I->grabValueFrom('#node-width'));
            $this->clickVisible($I, 'button[type="submit"]');
            $I->waitForJS('return location.pathname.includes("/orgmap/admin/index")', 10);
            Assert::assertTrue($node->refresh());
            Assert::assertSame($url, $node->custom_image);
            Assert::assertEquals([400, 200, 400, 400], [$node->pos_x, $node->pos_y, $node->width, $node->height]);
        } finally {
            unlink($path);
        }
    }

    /** Center a visible control before activating it, independent of sticky layout shifts. */
    private function clickVisible(\orgmap\AcceptanceTester $I, string $selector): void
    {
        $encoded = json_encode($selector, JSON_THROW_ON_ERROR);
        $I->waitForElementVisible($selector, 10);
        $I->executeJS('const e=document.querySelector(' . $encoded . ');'
            . 'e.scrollIntoView({behavior:"instant",block:"center",inline:"nearest"});'
            . 'e.click();');
    }

}
