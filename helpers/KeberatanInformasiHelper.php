<?php
namespace app\helpers;

use Yii;
use yii\db\Query;

class KeberatanInformasiHelper
{
   public static function getStatistikAlasan()
   {
        $data = (new \yii\db\Query())
            ->select(['alasan'])
            ->from('keberatan_informasi')
            ->all();

        $list = [];

        foreach ($data as $row) {
            $alasanArray = json_decode($row['alasan'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($alasanArray)) {
                $list[] = $alasanArray;
            }
        }

        // Jika ingin digabung semua jadi satu array flat (tanpa duplikat)
        $merged = [];
        foreach ($list as $alasanGroup) {
            foreach ($alasanGroup as $alasan) {
                $merged[$alasan] = true;
            }
        }

        return array_keys($merged); // hasil: array unik semua alasan
    }

}
