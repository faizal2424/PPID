<?php

namespace app\components;

use Yii;
use app\models\Notification;
use yii\db\Expression;
use Pusher\Pusher;
class NotificationHelper
{
    public static function push($eventName, $data = [])
    {
        $config = Yii::$app->params['pusher'];

        $pusher = new Pusher(
            $config['key'],
            $config['secret'],
            $config['app_id'],
            [
                'cluster' => $config['cluster'],
                'useTLS' => $config['useTLS'],
            ]
        );

        // kirim ke channel 'ppid-notification' (bisa ditambah dinamis pakai user_id / opd_id)
        $pusher->trigger('ppid-notification', $eventName, $data);
        
    }
    /**
     * Ambil notifikasi berdasarkan role dan optional opd_id (misal untuk ppid-dinas).
     * 
     * @param string|null $role
     * @param int|null $userId
     * @param int|null $opdId
     * @param int $limit
     * @return Notification[]
     */
    public static function getAll($role = null, $userId = null, $opdId = null, $limit = 50)
    {
        $user = Yii::$app->user->identity ?? null;
        $userId = $userId ?? $user->id ?? null;
        $role = $role ?? $user->rolename ?? null;
    
        if (!$role) {
            return [];
        }

        $query = Notification::find()
            ->where(new Expression("JSON_CONTAINS(receiver_roles, :role)"))
            ->addParams([':role' => json_encode($role)])
            ->orderBy(['created_at' => SORT_DESC]);

        if ($opdId || ($role === 'ppid-dinas' && $user && isset($user->profile->opd_id))) {
            $opdId = $opdId ?? $user->profile->opd_id ?? null;
          
            if ($opdId) {
                $query->andWhere(new Expression("JSON_CONTAINS(opd_ids, :opdId)"))
                    ->addParams([':opdId' => json_encode((int)$opdId)]);
            }
        }

        return $query->limit($limit)->all();
    }

    /**
     * Ambil notifikasi terbaru (default 5).
     */
    public static function getLatest($role = null, $userId = null, $opdId = null, $limit = 5)
    {
        return self::getAll($role, $userId, $opdId, $limit);
    }

    /**
     * Hitung jumlah notifikasi belum dibaca untuk user.
     */
    public static function getUnreadCount($role = null, $userId = null, $opdId = null)
    {
        $notifs = self::getAll($role, $userId, $opdId, 100); // batas maksimal untuk efisiensi

        $count = 0;
        foreach ($notifs as $notif) {
            if (!$notif->isRead()) {
                $count++;
            }
        }

        return $count;
    }
}
