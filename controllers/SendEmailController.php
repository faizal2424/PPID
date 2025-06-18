<?php 

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\helpers\VarDumper;

class SendEmailController extends Controller
{
    public function actionIndex()
{
    $to = 'guidonet911@gmail.com';
    $subject = 'Tes Email';
    $params = [
    'nama' => 'Kevint',
    'alasan' => 'Karena Chindo',
    'kodePermohonan' => '25-0001',
    ];

    try {
        $result = Yii::$app->mailer->compose('permohonan-ditolak', $params)
            ->setFrom(['noreply@semarangkab.go.id' => 'PPID Kab Semarang'])
            ->setTo($to)
            ->setSubject($subject)
            ->send();

        if ($result) {
            $message = "✅ Email berhasil dikirim ke: {$to} | Subjek: {$subject}";
            Yii::info($message, __METHOD__);
        } else {
            $message = "❌ Gagal mengirim email ke: {$to} | Subjek: {$subject}";
            Yii::error($message, __METHOD__);
        }

        return $message;

    } catch (\Throwable $e) {
        $error = "‼️ Exception saat kirim email ke: {$to} | Pesan: " . $e->getMessage();
        Yii::error($error, __METHOD__);
        return $error;
    }
}

}
