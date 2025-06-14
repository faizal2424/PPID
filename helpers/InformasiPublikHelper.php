<?php

namespace app\helpers;

use Yii;
use app\models\InformasiPublik;
use yii\db\Expression;

class InformasiPublikHelper
{
    public static function getStatistikKategori()
    {
        return InformasiPublik::find()
            ->select(['kategori_enum AS type', 'COUNT(*) AS jumlah'])
            ->where(['is_aktif' => 1])
            ->groupBy('type')
            ->asArray()
            ->all();
    }
}