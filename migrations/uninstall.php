<?php

use humhub\components\Migration;

class uninstall extends Migration
{
    public function up()
    {
        throw new \LogicException('Use the confirmed uninstall action in OrgMap administration.');
    }
}
