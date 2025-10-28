<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\helpers\Json;

class ChatbotAnalyticsController extends Controller
{
    public function actionIndex()
    {
        $supabaseUrl = Yii::$app->params['supabaseUrl'] . '/rest/v1/n8n_chat_histories';
        $supabaseKey = Yii::$app->params['supabaseServiceKey'];

        $headers = [
            "apikey: $supabaseKey",
            "Authorization: Bearer $supabaseKey",
            "Content-Type: application/json"
        ];

        $ch = curl_init($supabaseUrl . '?select=id');
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $data = Json::decode($response);
        $totalMessages = count($data);

        return $this->render('index', [
            'totalMessages' => $totalMessages,
        ]);
    }
}
