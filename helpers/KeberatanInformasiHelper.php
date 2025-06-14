<?php
namespace app\helpers;

use Yii;
use yii\db\Query;

class KeberatanInformasiHelper
{
    public static function getStatistikAlasan()
    {
        $db = Yii::$app->db;

        // Ambil seluruh alasan sebagai array
        $rawData = (new Query())
            ->select(['alasan'])
            ->from('keberatan_informasi')
            ->all();

        // Hitung frekuensi tiap alasan
        $counter = [];

        foreach ($rawData as $row) {
            $alasanArray = json_decode($row['alasan'], true);
            if (is_array($alasanArray)) {
                foreach ($alasanArray as $alasan) {
                    if (!isset($counter[$alasan])) {
                        $counter[$alasan] = 0;
                    }
                    $counter[$alasan]++;
                }
            }
        }

        // Ubah ke format array numerik untuk API
        $result = [];
        foreach ($counter as $alasan => $jumlah) {
            $result[] = [
                'alasan' => $alasan,
                'jumlah' => $jumlah
            ];
        }

        return $result;
    }
}
