<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\helpers\Json;

class ChatbotAnalyticsController extends Controller
{
    private $supabaseUrl;
    private $supabaseKey;

    public function init()
    {
        parent::init();
        $this->supabaseUrl = Yii::$app->params['supabaseUrl'];
        $this->supabaseKey = Yii::$app->params['supabaseServiceKey'];
    }

    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionData($days = 30)
    {
        // Hitung tanggal filter
        $dateFilter = date('Y-m-d', strtotime("-$days days"));
        
        // Ambil data dari Supabase dengan filter tanggal jika kolom created_at sudah ada
        $url = $this->supabaseUrl . '/rest/v1/n8n_chat_histories';
        
        // Query dengan filter (jika created_at belum ada, hapus filter tanggal)
        $query = '?select=*&order=id.desc';
        
        // Uncomment baris ini setelah kolom created_at ditambahkan
        // $query = '?select=*&created_at=gte.' . $dateFilter . '&order=created_at.desc';
        
        $headers = [
            "apikey: {$this->supabaseKey}",
            "Authorization: Bearer {$this->supabaseKey}",
            "Content-Type: application/json"
        ];

        $ch = curl_init($url . $query);
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return $this->asJson(['error' => 'Failed to fetch data from Supabase']);
        }

        $data = json_decode($response, true);
        if (!is_array($data)) {
            $data = [];
        }

        // Process analytics
        $analytics = $this->processAnalytics($data, $days);
        
        return $this->asJson($analytics);
    }

    private function processAnalytics($data, $days)
    {
        $totalChat = count($data);
        $sessions = array_column($data, 'session_id');
        $totalSession = count(array_unique($sessions));
        
        // Hitung active users (sessions dengan > 1 interaksi)
        $sessionFreq = array_count_values($sessions);
        $activeUsers = count(array_filter($sessionFreq, function($freq) {
            return $freq > 1;
        }));

        // Initialize counters
        $typeCount = ['human' => 0, 'ai' => 0];
        $questions = [];
        $intents = [];
        $sentiments = ['positive' => 0, 'neutral' => 0, 'negative' => 0];
        $sessionMessages = [];
        $hourlyActivity = array_fill(0, 24, 0);
        $dailyActivity = [];
        $unansweredMap = [];
        $conversationFlow = [
            'started' => 0,
            'firstQuestion' => 0,
            'gotAnswer' => 0,
            'continued' => 0,
            'completed' => 0
        ];

        // Process setiap message
        foreach ($data as $index => $row) {
            $sessionId = $row['session_id'];
            
            // Decode JSONB message
            $msg = is_array($row['message']) ? $row['message'] : json_decode($row['message'], true);
            
            if (!$msg || !isset($msg['type'])) {
                continue;
            }

            $type = $msg['type'];
            $content = trim($msg['content'] ?? '');
            
            // Count types
            if (isset($typeCount[$type])) {
                $typeCount[$type]++;
            }

            // Track session messages
            if (!isset($sessionMessages[$sessionId])) {
                $sessionMessages[$sessionId] = [];
                $conversationFlow['started']++;
            }
            $sessionMessages[$sessionId][] = $msg;

            // Extract timestamp (gunakan created_at jika ada, fallback ke parsing)
            $timestamp = null;
            if (isset($row['created_at'])) {
                $timestamp = $row['created_at'];
            }

            // Hourly & daily activity
            if ($timestamp) {
                $hour = (int)date('H', strtotime($timestamp));
                $date = date('Y-m-d', strtotime($timestamp));
                
                $hourlyActivity[$hour]++;
                $dailyActivity[$date] = ($dailyActivity[$date] ?? 0) + 1;
            }

            // Process human messages
            if ($type === 'human' && $content !== '') {
                $contentLower = strtolower($content);
                
                // Count questions
                $questions[$content] = ($questions[$content] ?? 0) + 1;
                
                // Categorize intent
                $intent = $this->categorizeIntent($contentLower);
                $intents[$intent] = ($intents[$intent] ?? 0) + 1;
                
                // Analyze sentiment
                $sentiment = $this->analyzeSentiment($contentLower);
                $sentiments[$sentiment]++;
                
                // Track conversation flow
                $msgCount = count($sessionMessages[$sessionId]);
                if ($msgCount === 1) {
                    $conversationFlow['firstQuestion']++;
                } elseif ($msgCount > 2) {
                    $conversationFlow['continued']++;
                }
                
                // Detect unanswered (fallback) questions
                if ($this->isFallback($data, $index)) {
                    if (!isset($unansweredMap[$contentLower])) {
                        $unansweredMap[$contentLower] = [
                            'question' => $content,
                            'count' => 0,
                            'lastSeen' => $timestamp ?? date('Y-m-d H:i:s')
                        ];
                    }
                    $unansweredMap[$contentLower]['count']++;
                    $unansweredMap[$contentLower]['lastSeen'] = $timestamp ?? date('Y-m-d H:i:s');
                }
            }

            // Track AI responses
            if ($type === 'ai') {
                $conversationFlow['gotAnswer']++;
            }
        }

        // Calculate completion (heuristic: sessions with at least 2 exchanges)
        $completedSessions = count(array_filter($sessionMessages, function($msgs) {
            return count($msgs) >= 4; // At least 2 human + 2 AI
        }));
        $conversationFlow['completed'] = $completedSessions;

        // Metrics calculation
        $avgSession = $totalSession > 0 ? round($totalChat / $totalSession, 1) : 0;
        $avgConvLength = count($sessionMessages) > 0 ? 
            round(array_sum(array_map('count', $sessionMessages)) / count($sessionMessages), 1) : 0;
        
        // Rates
        $completionRate = $totalSession > 0 ? round(($completedSessions / $totalSession) * 100, 1) : 0;
        $fallbackCount = count($unansweredMap);
        $fallbackRate = $totalChat > 0 ? round(($fallbackCount / $totalChat) * 100, 1) : 0;
        $containmentRate = max(0, 100 - $fallbackRate);
        
        // Mock data for features not yet implemented
        $csatScore = 78;
        $handoffRate = 5;
        $leadsCount = 0;
        $avgResponseTime = '1.2';
        $chatGrowth = '+12.5';

        // Top questions
        arsort($questions);
        $topQuestions = array_slice($questions, 0, 10, true);

        // Unanswered questions
        usort($unansweredMap, function($a, $b) {
            return $b['count'] - $a['count'];
        });
        $unansweredQuestions = array_slice($unansweredMap, 0, 10);

        // Trend data (daily)
        $trendData = $this->generateTrendData($dailyActivity, $days);

        // Peak hours
        $peakHoursData = [
            'labels' => array_map(function($h) {
                return str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
            }, range(0, 23)),
            'values' => array_values($hourlyActivity)
        ];

        // User journey funnel
        $journeyData = [
            'stages' => ['Mulai Chat', 'Pertanyaan Pertama', 'Dapat Jawaban', 'Lanjut Percakapan', 'Selesai'],
            'values' => [
                $conversationFlow['started'],
                $conversationFlow['firstQuestion'],
                $conversationFlow['gotAnswer'],
                $conversationFlow['continued'],
                $conversationFlow['completed']
            ]
        ];

        // Recent chats dengan sentiment
        $recentChats = array_slice($data, 0, 20);
        foreach ($recentChats as &$chat) {
            $msg = is_array($chat['message']) ? $chat['message'] : json_decode($chat['message'], true);
            $chat['message'] = $msg;
            $chat['sentiment'] = $this->analyzeSentiment($msg['content'] ?? '');
            $chat['timestamp'] = $chat['created_at'] ?? null;
        }

        return [
            // Key Metrics
            'totalChat' => $totalChat,
            'totalSession' => $totalSession,
            'activeUsers' => $activeUsers,
            'chatGrowth' => $chatGrowth,
            'avgResponseTime' => $avgResponseTime,
            'avgConvLength' => $avgConvLength,
            'csatScore' => $csatScore,
            
            // Performance Metrics
            'completionRate' => $completionRate,
            'containmentRate' => $containmentRate,
            'handoffRate' => $handoffRate,
            'fallbackRate' => $fallbackRate,
            'leadsCount' => $leadsCount,
            'avgSession' => $avgSession,
            
            // Charts Data
            'typeCount' => $typeCount,
            'topQuestions' => $topQuestions,
            'intentCategories' => $intents,
            'sentimentData' => $sentiments,
            'peakHours' => $peakHoursData,
            'trendData' => $trendData,
            'journeyData' => $journeyData,
            
            // Tables
            'unansweredQuestions' => $unansweredQuestions,
            'recentChats' => $recentChats,
        ];
    }

    private function categorizeIntent($content)
    {
        $keywords = [
            'Informasi Umum' => ['siapa', 'apa', 'berapa', 'kapan', 'dimana', 'nama', 'alamat', 'info', 'informasi'],
            'Keluhan' => ['tidak', 'gagal', 'error', 'masalah', 'rusak', 'salah', 'bingung'],
            'Panduan' => ['cara', 'bagaimana', 'tutorial', 'langkah', 'gimana', 'tolong'],
            'Layanan' => ['layanan', 'service', 'bantuan', 'help', 'daftar', 'register'],
        ];

        foreach ($keywords as $intent => $words) {
            foreach ($words as $word) {
                if (stripos($content, $word) !== false) {
                    return $intent;
                }
            }
        }

        return 'Lainnya';
    }

    private function analyzeSentiment($content)
    {
        $positive = ['bagus', 'baik', 'terima kasih', 'thanks', 'mantap', 'senang', 'sip', 'oke', 'ok'];
        $negative = ['buruk', 'jelek', 'tidak', 'gagal', 'error', 'kecewa', 'marah', 'susah'];

        $content = strtolower($content);
        
        foreach ($positive as $word) {
            if (stripos($content, $word) !== false) {
                return 'positive';
            }
        }
        
        foreach ($negative as $word) {
            if (stripos($content, $word) !== false) {
                return 'negative';
            }
        }
        
        return 'neutral';
    }

    private function isFallback($allData, $currentIndex)
    {
        // Cek apakah AI response berikutnya mengandung fallback indicator
        if ($currentIndex + 1 < count($allData)) {
            $nextRow = $allData[$currentIndex + 1];
            $msg = is_array($nextRow['message']) ? $nextRow['message'] : json_decode($nextRow['message'], true);
            
            if (($msg['type'] ?? '') === 'ai') {
                $aiContent = strtolower($msg['content'] ?? '');
                $fallbackKeywords = [
                    'tidak tahu',
                    'tidak paham',
                    'tidak mengerti',
                    'maaf',
                    'coba tanyakan',
                    'tidak dapat',
                    'belum bisa',
                    'tidak tersedia'
                ];
                
                foreach ($fallbackKeywords as $keyword) {
                    if (stripos($aiContent, $keyword) !== false) {
                        return true;
                    }
                }
            }
        }
        
        return false;
    }

    private function generateTrendData($dailyActivity, $days)
    {
        $labels = [];
        $values = [];

        // Generate labels untuk N hari terakhir
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('d M', strtotime($date));
            $values[] = $dailyActivity[$date] ?? 0;
        }

        return [
            'labels' => $labels,
            'values' => $values
        ];
    }

    public function actionExport()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $data = $this->actionData(30);
        
        // Generate CSV
        $csv = "Metric,Value\n";
        $csv .= "Total Chat," . $data['totalChat'] . "\n";
        $csv .= "Total Session," . $data['totalSession'] . "\n";
        $csv .= "Active Users," . $data['activeUsers'] . "\n";
        $csv .= "CSAT Score," . $data['csatScore'] . "%\n";
        $csv .= "Completion Rate," . $data['completionRate'] . "%\n";
        $csv .= "Containment Rate," . $data['containmentRate'] . "%\n";
        $csv .= "Fallback Rate," . $data['fallbackRate'] . "%\n";
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="chatbot_analytics_' . date('Y-m-d') . '.csv"');
        echo $csv;
        exit;
    }
}
