<?php
namespace app\components;

use Yii;
use yii\helpers\Html;

class EmailService
{
   public static function send($to, $subject, $view, $params = [], $from = null)
    {
        try {
            $result = Yii::$app->mailer->compose($view, $params)
                ->setFrom($from ?: ['noreply@semarangkab.go.id' => 'PPID Kab Semarang'])
                ->setTo($to)
                ->setSubject($subject)
                ->send();

            if ($result) {
                Yii::info("Email berhasil dikirim ke: {$to} | Subjek: {$subject}", __METHOD__);
            } else {
                Yii::error("Gagal mengirim email ke: {$to} | Subjek: {$subject}", __METHOD__);
            }

            return $result;
        } catch (\Throwable $e) {
            Yii::error("Exception saat kirim email ke: {$to} | Pesan: " . $e->getMessage(), __METHOD__);
            return false;
        }
    }

}
