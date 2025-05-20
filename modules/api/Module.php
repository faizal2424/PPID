<?php

namespace app\modules\api;

class Module extends \yii\base\Module
{
    public $controllerNamespace = 'app\modules\api\\v1\\controllers';

    public function init()
    {
        parent::init();
        \Yii::$app->user->enableSession = false; // Nonaktifkan sesi untuk API
    }
}