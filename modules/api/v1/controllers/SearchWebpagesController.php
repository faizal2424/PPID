<?php
namespace app\modules\api\v1\controllers;

use yii\rest\Controller;
use Yii;
use yii\web\Response;
use app\models\InformasiPublikInstansi;
use app\models\DokumenInformasiPublik;

class SearchWebpagesController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Simpan autentikasi lalu hapus untuk sementara
        $auth = $behaviors['authenticator'] ?? null;
        unset($behaviors['authenticator']);

        // Tambahkan CORS
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
        ];

        // Tambahkan kembali autentikasi, kecuali untuk OPTIONS
        if ($auth) {
            $behaviors['authenticator'] = $auth;
            $behaviors['authenticator']['except'] = ['options'];
        }

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['update'], $actions['delete']);
        return $actions;
    }

    /**
     * Endpoint pencarian sederhana
     * @param string $q kata kunci pencarian
     * @return array hasil pencarian
     */
    public function actionIndex($q = '')
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $q = trim($q);
        if ($q === '') {
            return [];
        }

        $results = [];

        // Informasi Publik Instansi
        $informasi = InformasiPublikInstansi::find()
            ->select(['uuid', 'judul'])
            ->where(['like', 'judul', $q])
            ->limit(10)
            ->asArray()
            ->all();

        foreach ($informasi as $item) {
            $results[] = [
                'type' => 'Informasi Publik',
                'judul' => $item['judul'],
                'url' => '/daftar-informasi-publik-ppid-kabupaten',
            ];
        }

        // Dokumen Informasi Publik + OPD
        $dokumen = DokumenInformasiPublik::find()
            ->alias('d')
            ->select(['d.uuid', 'd.nama_dokumen', 'opd.nama_opd'])
            ->joinWith(['fkOpd opd'], false)
            ->where([
                'or',
                ['like', 'd.nama_dokumen', $q],
                ['like', 'opd.nama_opd', $q],
            ])
            ->limit(10)
            ->asArray()
            ->all();

        foreach ($dokumen as $item) {
            $results[] = [
                'type' => 'Dokumen Informasi Publik',
                'judul' => $item['nama_dokumen'],
                'opd' => $item['nama_opd'] ?? '',
                'url' => '/dokumen-informasi-publik/' . $item['uuid'],
            ];
        }

        return $results;
    }
}
