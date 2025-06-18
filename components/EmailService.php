<?php
namespace app\components;

use Yii;
use yii\helpers\Html;

class EmailService
{
  public static function send($to, $subject, $view, $params = [], $from = [])
    {
        if (!Yii::$app->params['mailEnabled']) {
            Yii::info("📭 Pengiriman email dimatikan (mailEnabled = false)", __METHOD__);
            return false;
        }

        // Gunakan default sender jika $from kosong
        if (empty($from)) {
            $from = [Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']];
        }

        try {
            $result = Yii::$app->mailer->compose($view, $params)
                ->setFrom($from)
                ->setTo($to)
                ->setSubject($subject)
                ->send();

            if ($result) {
                Yii::info("✅ Email berhasil dikirim ke: {$to} | Subjek: {$subject}", __METHOD__);
            } else {
                Yii::error("❌ Gagal mengirim email ke: {$to} | Subjek: {$subject}", __METHOD__);
            }

            return $result;
        } catch (\Throwable $e) {
            Yii::error("‼️ Exception saat kirim email ke: {$to} | Pesan: " . $e->getMessage(), __METHOD__);
            return false;
        }
    }


}
