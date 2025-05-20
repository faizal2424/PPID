<?php

namespace app\helpers;

use app\models\Opd;
use app\models\Profile;
use yii\helpers\ArrayHelper;

class OpdHelper
{
    /**
     * Mengambil list OPD untuk Select2.
     * OPD yang sudah dipakai oleh Profile akan diberi opsi disabled.
     *
     * @param bool $withDisabledApplies apakah mengatur item yang disabled
     * @return array
     */
    public static function getSelect2ListWithDisabled(bool $withDisabledApplies = true): array
    {
        $allOpd = Opd::find()->all();

        $usedOpdIds = Profile::find()
            ->select('opd_id')
            ->where(['not', ['opd_id' => null]])
            ->column();

        $data = [];
        foreach ($allOpd as $opd) {
            $data[] = [
                'id' => $opd->id,
                'text' => $opd->nama_opd,
                'disabled' => $withDisabledApplies && in_array($opd->id, $usedOpdIds),
            ];
        }

        return $data;
    }

    /**
     * Mengambil list OPD standar (tanpa disable), cocok untuk dropDownList biasa.
     *
     * @return array [id => nama_opd]
     */
    public static function getList(): array
    {
        return ArrayHelper::map(Opd::find()->all(), 'id', 'nama_opd');
    }
}
