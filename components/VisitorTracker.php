<?php

namespace app\components;

use Yii;
use yii\base\Component;
use app\models\VisitorStats;

class VisitorTracker extends Component
{
    public $intervalSeconds = 600; // 10 menit
    public $dailyLimitPerIP = false; // aktifkan limiter default per IP per hari

    public function track()
    {
        $request = Yii::$app->request;
        $ip = $request->userIP;
        $agent = $request->userAgent;
        $now = time();
        $intervalTime = date('Y-m-d H:i:s', $now - $this->intervalSeconds);

        // Jika pembatasan harian per IP aktif
        if ($this->dailyLimitPerIP) {
            $startOfDay = date('Y-m-d 00:00:00', $now);
            $alreadyToday = VisitorStats::find()
                ->where(['ip_address' => $ip])
                ->andWhere(['>=', 'visit_time', $startOfDay])
                ->exists();

            if ($alreadyToday) {
                return; // Skip jika sudah tercatat hari ini
            }
        } else {
            // Jika hanya berdasarkan interval
            $alreadyExists = VisitorStats::find()
                ->where(['ip_address' => $ip])
                ->andWhere(['user_agent' => $agent])
                ->andWhere(['>=', 'visit_time', $intervalTime])
                ->exists();

            if ($alreadyExists) {
                return; // Skip pencatatan
            }
        }

        // Simpan kunjungan baru
        $visitor = new VisitorStats();
        $visitor->ip_address = $ip;
        $visitor->type = 'Backend';
        $visitor->user_agent = $agent;
        $visitor->url = $request->url;
        $visitor->referer = $request->referrer;
        $visitor->visit_time = date('Y-m-d H:i:s');
        $visitor->save(false);
    }
}
