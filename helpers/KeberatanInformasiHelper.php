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
            ->andWhere(['<>', 'alasan', '[]']) // hindari data kosong
            ->all();

        $counter = [];

        foreach ($data as $row) {
            $alasanString = $row['alasan'];

            // Coba decode JSON
            $decoded = json_decode($alasanString, true);

            // Validasi: harus array dan tidak kosong
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && !empty($decoded)) {
                foreach ($decoded as $item) {
                    // Sanitasi string (trim)
                    $item = trim($item);
                    if (!empty($item)) {
                        $counter[$item] = ($counter[$item] ?? 0) + 1;
                    }
                }
            }
        }

        // Ubah ke array numerik (untuk chart atau API)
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
