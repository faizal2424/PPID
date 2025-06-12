<?php
namespace app\modules\api\v1\controllers;

use yii\rest\ActiveController;
use Yii;
use yii\web\Response;
use yii\data\ActiveDataProvider;
use app\models\InformasiPublikInstansi;
use app\models\DokumenInformasiPublik;

class SearchWebpagesController extends ActiveController
{
    public function actionIndex($q = '')
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $q = trim($q);
        if ($q === '') {
            return [];
        }

        $results = [];

        $informasi = InformasiPublikInstansi::find()
            ->select(['uuid', 'judul'])
            ->where(['like', 'judul', $q])
            ->asArray()
            ->limit(10)
            ->all();

        foreach ($informasi as $item) {
            $results[] = [
                'type' => 'Informasi Publik',
                'judul' => $item['judul'],
                'url' => '/daftar-informasi-publik-ppid-kabupaten',
            ];
        }

        $dokumen = DokumenInformasiPublik::find()
            ->select(['dokumen_informasi_publik.uuid', 'dokumen_informasi_publik.nama_dokumen'])
            ->joinWith('fkOpd') // pastikan relasi ini benar
            ->where(['like', 'dokumen_informasi_publik.nama_dokumen', $q])
            ->orWhere(['like', 'fk_opd.nama_opd', $q]) // gunakan alias tabel, bukan relasi
            ->asArray()
            ->limit(10)
            ->all();

        foreach ($dokumen as $item) {
            $results[] = [
                'type' => 'Dokumen Informasi Publik',
                'judul' => $item['nama_dokumen'],
                'opd' => $item['fkOpd']['nama_opd'] ?? '',
                'url' => '/dokumen-informasi-publik/' . $item['uuid'],
            ];
        }

        return $results;
    }
}
