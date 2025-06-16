<?php 
namespace app\models;

use Yii;
class Notification extends \yii\db\ActiveRecord
{
    public static function tableName() {
        return 'notification';
    }

    public static function unreadCount() {
        return self::find()->where(['is_read' => 0])->count();
    }

    public static function latest($limit = 10) {
        return self::find()->orderBy(['created_at' => SORT_DESC])->limit($limit)->all();
    }

    public function markAsRead()
    {
        $this->is_read = 1;
        return $this->save(false);
    }
   public static function getNotificationIcon($type) {
        $icons = [
            'permintaan'      => 'fas fa-file-alt',
            'dokumen'         => 'fas fa-file',
            'akses_pengguna'  => 'fas fa-users',
            'laporan'         => 'fas fa-chart-line',
            'tindak_lanjut'   => 'fas fa-exclamation-triangle',
        ];

        return isset($icons[$type]) ? $icons[$type] : 'fas fa-info-circle';
    }

    public static function createNotif($type, $message, $url)
    {
        $notif = new self();
        $notif->type = $type;
        $notif->message = $message;
        $notif->target_url = $url;
        return $notif->save(false);
    }

}
