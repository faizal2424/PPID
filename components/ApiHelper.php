<?php

namespace app\components;

use Yii;

class ApiHelper 
{
    public static function unauthorized($message = 'Unauthorized', $statusCode = 403)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        Yii::$app->response->statusCode = $statusCode;
        Yii::$app->response->data = [
            'status' => 'error',
            'message' => $message,
        ];

        Yii::$app->response->send();
        Yii::$app->end();
    }

    public static function success($data = [], $statusCode = 200)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        Yii::$app->response->statusCode = $statusCode;
        Yii::$app->response->data = [
            'status' => 'success',
            'data' => $data,
        ];

        Yii::$app->response->send();
        Yii::$app->end();
    }
}