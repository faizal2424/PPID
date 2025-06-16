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
            ->where(['IS NOT', 'alasan', null])
            ->all();

        $counter = [];

        foreach ($data as $row) {
            $alasanArray = json_decode($row['alasan'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($alasanArray)) {
                foreach ($alasanArray as $alasan) {
                    $counter[$alasan] = ($counter[$alasan] ?? 0) + 1;
                }
            }
        }

        // Format hasil akhir
        $result = [];
        foreach ($counter as $alasan => $jumlah) {
            $result[] = [
                'alasan' => $alasan,
                'jumlah' => $jumlah,
            ];
        }

        return $result;
    }

}
