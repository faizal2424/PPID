<?php

namespace app\components;

use Yii;

class PpidHelper
{
    public static function isPpidDinas()
    {
        return Yii::$app->user->can('ppid-dinas');
    }

    public static function isNotPpidDinas()
    {
        return !self::isPpidDinas();
    }

    public static function isPpidUtama()
    {
        return Yii::$app->user->can('ppid-utama');
    }

    public static function isPpidStaff()
    {
        return Yii::$app->user->can('ppid-staff');
    }

    // Tambahkan helper lainnya sesuai kebutuhan
}
