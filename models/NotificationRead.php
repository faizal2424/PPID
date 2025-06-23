<?php
namespace app\models;
use Yii;
class NotificationRead extends \yii\db\ActiveRecord
{
    public static function tableName() { return 'notification_read'; }

    public static function markAsRead($notificationId, $userId = null)
    {
        $userId ??= Yii::$app->user->id;

        $record = self::findOne(['notification_id' => $notificationId, 'user_id' => $userId]);
        if (!$record) {
            $record = new self([
                'notification_id' => $notificationId,
                'user_id' => $userId,
                'is_read' => true,
                'read_at' => date('Y-m-d H:i:s'),
            ]);
        } else {
            $record->is_read = true;
            $record->read_at = date('Y-m-d H:i:s');
        }

        $record->save(false);
    }
}
