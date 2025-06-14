<?php

namespace app\modules\api\v1\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\Response;
use app\models\PermohonanInformasi;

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
        $post = Yii::$app->request->bodyParams;
        // echo "<pre>";
        // print_r($post);
        // exit();
        $model = new PermohonanInformasi();
        $model->attributes = [
            'kategori_permintaan' => $post['kategori_permintaan'],
            'nik' => $post['nik'],
            'nama_lengkap' => $post['nama_lengkap'],
            'jenis_kelamin' => $post['jenis_kelamin'],
            'alamat' => $post['alamat'],
            'email' => $post['email'],
            'telepon' => $post['telepon'],
            'pekerjaan' => $post['pekerjaan'],
            'rincian_informasi' => $post['rincian_informasi'],
            'tujuan_penggunaan' => $post['tujuan_penggunaan'],
            'cara_memperoleh' => $post['cara_memperoleh'],
            'salinan_informasi' => $post['salinan_informasi'],
            'cara_mendapatkan' => $post['cara_mendapatkan'],
            'status_verifikasi' => $post['status_verifikasi'],
            'ktp_pribadi' => base64_decode($post['ktp_pribadi']),
            'tahun' => date('Y'),
            'metode' => 'Online',
            'uuid' => Yii::$app->security->generateRandomString(36),
        ];

        if ($model->save(false)) {
            return ['status' => 'success', 'id' => $model->id];
        }
        return ['status' => 'error', 'errors' => $model->errors];
    }
}
