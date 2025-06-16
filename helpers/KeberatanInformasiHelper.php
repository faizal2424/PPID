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
            // Decode JSON ke array
            $alasanArray = json_decode($row['alasan'], true);

            // Pastikan decoding berhasil dan bertipe array
            if (json_last_error() === JSON_ERROR_NONE && is_array($alasanArray)) {
                foreach ($alasanArray as $alasan) {
                    // Hitung jumlah kemunculan tiap alasan
                    $counter[$alasan] = ($counter[$alasan] ?? 0) + 1;
                }
            }
        }

        // Format data menjadi array asosiatif numerik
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
