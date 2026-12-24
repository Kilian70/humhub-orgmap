<?php

namespace humhub\modules\orgmap\helpers;

use humhub\modules\space\models\Space;

final class SpacePresentationHelper
{
    public static function imageUrl(Space $space): string
    {
        return $space->getImage()->getUrl();
    }

    public static function aboutUrl(Space $space): string
    {
        return $space->createUrl('/space/space/about');
    }
}
