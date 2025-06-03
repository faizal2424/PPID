<?php

namespace app\modules\api\v1\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\Response;

class TokenController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Tambahkan CORS agar bisa diakses publik
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
        ];

        return $behaviors;
    }

    public function actionIndex()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $secretKey = Yii::$app->params['sliderApiSecret'] ?? 'default-secret';
        $currentInterval = floor(time() / 300); // Token berlaku per 5 menit
        $token = hash('sha256', $secretKey . $currentInterval);

        return [
            'value' => 1,
            'message' => 'Token generated successfully',
            'token' => $token,
            'expired_in' => 300 - (time() % 300), // Detik sisa sebelum interval berikutnya
        ];
    }
}
