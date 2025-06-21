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
            // Kembalikan array id => nama jika tidak perlu disabled
            if (!$withDisabledApplies) {
                $data[$opd->id] = $opd->nama_opd;
            } else {
                $data[] = [
                    'id' => $opd->id,
                    'text' => $opd->nama_opd,
                    'disabled' => in_array($opd->id, $usedOpdIds),
                ];
            }
        }

        return $data;
    }

    public static function getSelect2List(): array
    {
        $usedOpdIds = \app\models\Profile::find()
            ->select('opd_id')
            ->where(['not', ['opd_id' => null]])
            ->column();

        return \yii\helpers\ArrayHelper::map(
            \app\models\Opd::find()
                ->where(['not in', 'id', $usedOpdIds])
                ->orderBy('nama_opd')
                ->all(),
            'id',
            'nama_opd'
        );
    }


    public static function isOpdAlreadyUsed($opdId): bool
    {
        return Profile::find()
            ->where(['opd_id' => $opdId])
            ->exists();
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
