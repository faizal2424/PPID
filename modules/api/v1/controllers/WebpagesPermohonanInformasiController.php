<?php

namespace app\modules\api\v1\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\Response;
use app\models\PermohonanInformasi;
use yii\web\UploadedFile;
class WebpagesPermohonanInformasiController extends Controller
{
    public function behaviors()
    {
        return [
            'contentNegotiator' => [
                'class'   => \yii\filters\ContentNegotiator::class,
                'formats' => ['application/json' => Response::FORMAT_JSON],
            ],
        ];
    }

    public function actionCreate()
    {
        try {
            $post = Yii::$app->request->post();

            $uploadedFile = UploadedFile::getInstanceByName('ktp_pribadi');

            $model = new PermohonanInformasi();
            $model->attributes = [
                'kategori_permintaan' => $post['kategori_permintaan'] ?? null,
                'tanggal_permohonan' => date('Y-m-d'),
                'nik' => $post['nik'] ?? null,
                'nama_lengkap' => $post['nama_lengkap'] ?? null,
                'jenis_kelamin' => $post['jenis_kelamin'] ?? null,
                'alamat' => $post['alamat'] ?? null,
                'email' => $post['email'] ?? null,
                'telepon' => $post['telepon'] ?? null,
                'pekerjaan' => $post['pekerjaan'] ?? null,
                'rincian_informasi' => $post['rincian_informasi'] ?? null,
                'tujuan_penggunaan' => $post['tujuan_penggunaan'] ?? null,
                'cara_memperoleh' => $post['cara_memperoleh'] ?? null,
                'salinan_informasi' => $post['salinan_informasi'] ?? null,
                'cara_mendapatkan' => $post['cara_mendapatkan'] ?? null,
                'status_verifikasi' => 'menunggu',
                'ktp_pribadi' => $uploadedFile ? file_get_contents($uploadedFile->tempName) : null,
                'tahun' => date('Y'),
                'metode' => 'Online',
            ];

            if ($model->save(false)) {
                return ['status' => 'success', 'id' => $model->id];
            }

            return ['status' => 'error', 'errors' => $model->getErrors()];
        } catch (\Throwable $e) {
            Yii::error($e->getMessage() . "\n" . $e->getTraceAsString(), __METHOD__);
            Yii::$app->response->statusCode = 500;
            return ['status' => 'exception', 'message' => $e->getMessage()];
        }
    }

}
