<?php 
namespace app\models;

use Yii;

use app\models\NotificationRead;
class Notification extends \yii\db\ActiveRecord
{
    public static function tableName() {
        return 'notification';
    }


     // Relasi: status baca user saat ini
     public function getReadStatus()
     {
         return $this->hasOne(NotificationRead::class, ['notification_id' => 'id'])
             ->andWhere(['user_id' => Yii::$app->user->id]);
     }
 
     public function isRead()
     {
         return $this->readStatus && $this->readStatus->is_read;
     }
 
     // Tambah notifikasi baru
     public static function add($type, $idSource, array $roles, $opdIds, $message = null, $status = 'menunggu', $sendEmail = false, $targetUrl = null)
     {
         $notif = new self();
         $notif->type = $type;
         $notif->id_source = $idSource;
         $notif->receiver_roles = $roles;
         $notif->opd_ids = $opdIds;
         $notif->message = $message;
         $notif->status = $status;
         $notif->send_email = $sendEmail;
         $notif->target_url = $targetUrl;
         $notif->created_by = Yii::$app->user->id ?? null;
         if ($notif->save(false)) {
            // ✅ Trigger Pusher jika berhasil disimpan
            try {
                \app\components\NotificationHelper::push('new-notification', [
                    'id' => $notif->id,
                    'message' => $message,
                    'type' => $type,
                    'status' => $status,
                    'target_url' => $targetUrl,
                    'created_at' => Yii::$app->formatter->asDatetime($notif->created_at),
                    'receiver_roles' => $roles,
                    'opd_ids' => $opdIds,
                ]);
                
            } catch (\Throwable $e) {
                Yii::error('Gagal mengirim notifikasi realtime via Pusher: ' . $e->getMessage());
            }
        }
    

     }
 
     // Ikon notifikasi berdasarkan tipe
     public static function getNotificationIcon($type)
     {
         $icons = [
             'permohonan'      => 'fas fa-file-alt',
             'dokumen'         => 'fas fa-file',
             'akses_pengguna'  => 'fas fa-users',
             'laporan'         => 'fas fa-chart-line',
             'tindak_lanjut'   => 'fas fa-exclamation-triangle',
         ];
 
         return $icons[$type] ?? 'fas fa-info-circle';
     }

}
