<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\helpers\Json;

class ChatbotAnalyticsController extends Controller
{
    public function actionIndex()
    {
        $url = Yii::$app->params['supabaseUrl'] . '/rest/v1/n8n_chat_histories';
        $key = Yii::$app->params['supabaseServiceKey'];

        $headers = [
            "apikey: $key",
            "Authorization: Bearer $key",
            "Content-Type: application/json"
        ];

      
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url . '/n8n_chat_histories?select=*',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'apikey: ' . $key,
                'Authorization: Bearer ' . $key,
                'Content-Type: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $data = Json::decode($response);
        if (!is_array($data)) $data = [];

        $totalChat = count($data);
        $totalSession = count(array_unique(array_column($data, 'session_id')));

        $typeCount = ['human' => 0, 'ai' => 0];
        $questions = [];

        foreach ($data as $row) {
            $msg = $row['message'];
            if (!is_array($msg)) $msg = Json::decode($msg, true);
            $type = $msg['type'] ?? 'unknown';
            $typeCount[$type] = ($typeCount[$type] ?? 0) + 1;

            if ($type === 'human') {
                $content = strtolower(trim($msg['content'] ?? ''));
                if ($content !== '') {
                    $questions[$content] = ($questions[$content] ?? 0) + 1;
                }
            }
        }

        arsort($questions);
        $topQuestions = array_slice($questions, 0, 5, true);

        return [
            'totalChat' => $totalChat,
            'totalSession' => $totalSession,
            'typeCount' => $typeCount,
            'topQuestions' => $topQuestions,
            'data' => $data,
        ];
    }
}

