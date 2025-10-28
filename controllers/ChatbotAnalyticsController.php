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

        // Ambil semua data (contoh, bisa pakai RPC di Supabase nanti)
        $ch = curl_init($url . '?select=session_id,message');
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        echo "<pre>";
        print_r($data); exit;
        $totalMessages = count($data);
        $uniqueUsers = count(array_unique(array_column($data, 'session_id')));

        $ratio = ['human' => 0, 'bot' => 0];
        $questions = [];
        foreach ($data as $row) {
            $msg = json_decode($row['message'], true);
            if ($msg['type'] === 'human') {
                $ratio['human']++;
                $questions[$msg['content']] = ($questions[$msg['content']] ?? 0) + 1;
            } else {
                $ratio['bot']++;
            }
        }

        arsort($questions);
        $topQuestions = [];
        foreach (array_slice($questions, 0, 10) as $q => $n) {
            $topQuestions[] = ['question' => $q, 'total' => $n];
        }

        $stats = [
            'totalMessages' => $totalMessages,
            'uniqueUsers' => $uniqueUsers,
            'avgPerUser' => $uniqueUsers ? round($totalMessages / $uniqueUsers, 2) : 0,
        ];

        $dailyTrend = []; // nanti bisa isi dari kolom created_at kalau sudah ada

        return $this->render('index', compact('stats', 'ratio', 'topQuestions', 'dailyTrend'));
    }
}

