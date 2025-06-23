<?php

namespace app\components;

use Yii;
use app\models\Notification;
use yii\db\Expression;
use Pusher\Pusher;
use yii\helpers\Url;
class NotificationHelper
{
    public static function handlePermohonanInsert($model)
    {
        $roles = ['ppid-utama', 'ppid-staff']; // default
        $opdIds = [];

        if (!Yii::$app->user->isGuest) {
            $user = Yii::$app->user->identity;

            // Jika user ppid-dinas
            if (Yii::$app->authManager->checkAccess($user->id, 'ppid-dinas')) {
                if (!empty($user->profile->opd_id)) {
                    $opdIds = [(int)$user->profile->opd_id];
                    $roles[] = 'ppid-dinas';
                }
            }

            // Jika user ppid-staff
            elseif (Yii::$app->authManager->checkAccess($user->id, 'ppid-staff')) {
                if (!empty($model->opd_id)) {
                    $decoded = is_string($model->opd_id)
                        ? json_decode($model->opd_id, true)
                        : $model->opd_id;

                    if (is_array($decoded)) {
                        $opdIds = array_map('intval', $decoded);
                        $roles[] = 'ppid-dinas';
                    }
                }
            }
        }

        // Buat pesan
        $message = empty($opdIds)
            ? 'Permohonan baru ( ' . $model->kode_permohonan . ' ) tanpa OPD'
            : 'Permohonan baru ( ' . $model->kode_permohonan . ' )';

        $targetUrl = Url::to(['/permohonan-informasi/update', 'uuid' => $model->uuid]);

        Notification::add(
            'permohonan',
            $model->id,
            array_unique($roles),
            $opdIds,
            $message,
            'menunggu',
            true,
            $targetUrl
        );
    }

    /**
     * Tangani notifikasi saat permohonan diperbarui.
     * 
     * @param \app\models\PermohonanInformasi $model
     */
    public static function handlePermohonanUpdated($model)
    {
        $latestNotif = Notification::find()
            ->where(['type' => 'permohonan', 'id_source' => $model->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->one();

        // Ambil OPD ID dari model
        $currentOpdIds = [];
        if (!empty($model->opd_id)) {
            $decoded = is_string($model->opd_id) ? json_decode($model->opd_id, true) : $model->opd_id;
            if (is_array($decoded)) {
                $currentOpdIds = array_map('intval', $decoded);
            }
        }

        // Default
        $roles = ['ppid-utama', 'ppid-staff'];
        $opdIds = $currentOpdIds;

        // Tambah role & opd berdasarkan user
        if (!Yii::$app->user->isGuest) {
            $user = Yii::$app->user->identity;

            if (Yii::$app->authManager->checkAccess($user->id, 'ppid-dinas')) {
                $opdId = $user->profile->opd_id ?? null;
                if ($opdId) {
                    $opdIds = [(int) $opdId];
                    $roles[] = 'ppid-dinas';
                }
            } elseif (Yii::$app->authManager->checkAccess($user->id, 'ppid-staff')) {
                if (!empty($model->opd_id)) {
                    $decoded = is_string($model->opd_id) ? json_decode($model->opd_id, true) : $model->opd_id;
                    if (is_array($decoded)) {
                        $opdIds = array_map('intval', $decoded);
                        $roles[] = 'ppid-dinas';
                    }
                }
            }
        }

        $message = empty($opdIds)
            ? 'Permohonan ( ' . $model->kode_permohonan . ' ) diperbarui tanpa OPD'
            : 'Permohonan ( ' . $model->kode_permohonan . ' ) diperbarui';

        $targetUrl = Url::to(['/permohonan-informasi/update', 'uuid' => $model->uuid]);

        if ($latestNotif) {
            // Jika OPD kosong, update notif lama
            if (empty($opdIds)) {
                $latestNotif->message = $message;
                $latestNotif->target_url = $targetUrl;
                $latestNotif->opd_ids = [];
                $latestNotif->updated_at = date('Y-m-d H:i:s');
                $latestNotif->save(false);
            } else {
                // Jika opd_ids sama, skip
                if (json_encode($latestNotif->opd_ids) === json_encode($opdIds)) {
                    return;
                }

                // Jika berbeda, kirim baru
                Notification::add(
                    'permohonan',
                    $model->id,
                    array_unique($roles),
                    $opdIds,
                    $message,
                    'diproses',
                    true,
                    $targetUrl
                );
            }
        } else {
            // Tidak ada notif sebelumnya
            Notification::add(
                'permohonan',
                $model->id,
                array_unique($roles),
                $opdIds,
                $message,
                'diproses',
                true,
                $targetUrl
            );
        }
    }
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
