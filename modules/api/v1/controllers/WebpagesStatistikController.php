<?php
namespace app\modules\api\v1\controllers;

use yii\rest\Controller;
use Yii;
use yii\web\Response;
use app\helpers\PermohonanStatHelper;
use app\helpers\InformasiPublikHelper;

class WebpagesStatistikController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
         // Tambahkan CORS agar bisa diakses publik
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
        ];

        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    public function actionChartData($tahun = null, $opdId = null)
    {
    
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $statusStats = PermohonanStatHelper::countByStatus($tahun, $opdId);
        $informasipublikByKategori = InformasiPublikHelper::getStatistikKategori();
        
        // $timeStats = PermohonanStatHelper::avgProcessTimeMonthly($tahun, $opdId);
        // $statusTrend = PermohonanStatHelper::countMonthlyByStatus($tahun, $opdId);

        return [
            'status' => $statusStats,
            'kategori' => $informasipublikByKategori,
            // 'waktuProses' => $timeStats,
            // 'statusTrend' => $statusTrend,
        ];
    }

}