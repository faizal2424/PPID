<?php
namespace app\components;

use Yii;
use yii\helpers\Html;

class EmailService
{
    /**
     * Kirim email dengan opsi tambahan attachment
     *
     * @param string|array $to
     * @param string $subject
     * @param string $view - nama file di views/mail (tanpa ekstensi .php)
     * @param array $params - parameter yang dikirim ke template
     * @param array $from - format: ['email@domain.com' => 'Nama']
     * @param array $attachments - array path file penuh, ex: ['/full/path/to/file.pdf']
     */
    public static function send($to, $subject, $view, $params = [], $from = [], $attachments = [])
    {
        if (!Yii::$app->params['mailEnabled']) {
            Yii::info("📭 Pengiriman email dimatikan (mailEnabled = false)", __METHOD__);
            return false;
        }

        if (empty($from)) {
            $from = [Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']];
        }

        try {
            $mailer = Yii::$app->mailer->compose($view, $params)
                ->setFrom($from)
                ->setTo($to)
                ->setSubject($subject);

            // Tambahkan lampiran jika ada
            foreach ($attachments as $filePath) {
                if (file_exists($filePath)) {
                    $mailer->attach($filePath);
                } else {
                    Yii::warning("⚠️ File lampiran tidak ditemukan: $filePath", __METHOD__);
                }
            }

            $result = $mailer->send();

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
