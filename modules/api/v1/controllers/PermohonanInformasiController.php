<?php

namespace app\modules\api\v1\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\UploadedFile;
use yii\web\Response;
use app\models\PermohonanInformasi;
use yii\helpers\StringHelper;

class PermohonanInformasiController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    public function actionCreate()
    {
        $model = new PermohonanInformasi();
        $request = Yii::$app->request;

        $model->attributes = $request->post();

        $model->uuid = Yii::$app->security->generateRandomString(36);
        $model->kode_permohonan = strtoupper(uniqid('INF-'));
        $model->tahun = date('Y');
        $model->nomor_urut = $this->generateNomorUrut();
        $model->tanggal_permohonan = date('Y-m-d');
        $model->metode = 'Online';

        // File upload
        $ktp = UploadedFile::getInstanceByName('ktp_pribadi');
        if ($ktp) {
            $model->ktp_pribadi = file_get_contents($ktp->tempName);
        } else {
            return ['success' => false, 'message' => 'File KTP wajib diupload.'];
        }

        // Validasi dan simpan
        if ($model->validate() && $model->save(false)) {
            return [
                'success' => true,
                'message' => 'Permohonan berhasil dikirim',
                'kode_permohonan' => $model->kode_permohonan,
            ];
        }

        return [
            'success' => false,
            'message' => 'Gagal menyimpan data',
            'errors' => $model->getErrors(),
        ];
    }

    private function generateNomorUrut()
    {
        $tahun = date('Y');
        $last = PermohonanInformasi::find()
            ->where(['tahun' => $tahun])
            ->orderBy(['nomor_urut' => SORT_DESC])
            ->one();
        return $last ? $last->nomor_urut + 1 : 1;
    }
}
