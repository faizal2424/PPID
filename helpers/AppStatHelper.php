<?php

namespace app\helpers;

use app\models\Profile;
use yii\db\Expression;

class AppStatHelper
{
    public static function summary()
    {
       return [
            'pic_belum_verifikasi' => self::totalPicBelumVerifikasi(),
        ];
    }

    public static function totalPicBelumVerifikasi()
    {
        return Profile::find()
            ->alias('p')
            ->joinWith(['user u'])
            ->join('INNER JOIN', 'auth_assignment a', 'a.user_id = u.id')
            ->where(['a.item_name' => 'ppid-dinas'])
            ->andWhere(['p.is_verified' => 0])
            ->andWhere(['IS NOT', 'p.opd_id', null])
            ->count();
    }

}
