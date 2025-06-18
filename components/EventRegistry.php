<?php 
namespace app\components;

use yii\base\Event;
use app\models\PermohonanInformasi;
use app\models\KeberatanInformasi;
use app\models\Notification;
use Yii;
use app\components\EmailService;
use app\components\PpidHelper;
class EventRegistry
{
   public static function register()
    {
        // Saat permohonan informasi publik dibuat
        Event::on(PermohonanInformasi::class, PermohonanInformasi::EVENT_AFTER_INSERT, function ($event) {
            /** @var PermohonanInformasi $model */
            $model = $event->sender;

            Notification::createNotif(
                'permintaan',
                '1 permohonan informasi publik baru dengan kode #' . $model->kode_permohonan,
                '/permohonan-informasi/update?uuid='.$model->uuid
            );
            // sent email ke Pemohon setelah berhasil create
            $nama = $model->nama_lengkap ?: ($model->nama_lembaga ?: $model->nama_kelompok);

            \Yii::info("Mengirim email permohonan diterima ke: {$model->email} untuk kode {$model->kode_permohonan}", __METHOD__);

            EmailService::send(
                    $model->email,
                    'Permohonan Informasi Anda Diterima',
                    'permohonan-ditolak', // nama view di @app/mail/permohonan-ditolak.php
                    [
                        'nama' => $nama,
                        'tanggalPermohonan' => PpidHelper::formatTanggalIndonesiaFull($model->tanggal_permohonan),
                        'kodePermohonan' => $model->kode_permohonan,
                    ],
                );
        });
        // Event untuk kirim email jika permohonan ditolak
        Event::on(PermohonanInformasi::class, PermohonanInformasi::EVENT_AFTER_UPDATE, function ($event) {
            /** @var PermohonanInformasi $model */
            $model = $event->sender;
         
            // Cek apakah 'status_verifikasi' berubah dan nilainya sekarang 'Ditolak'
            if ($model->status_verifikasi === 'Ditolak') {
                
                Notification::createNotif(
                    'tindak_lanjut',
                    '1 Permohonan informasi ditolak dengan kode #' . $model->kode_permohonan,
                    '/permohonan-informasi/update?uuid='.$model->uuid
                );
                $nama = $model->nama_lengkap ?: ($model->nama_lembaga ?: $model->nama_kelompok);

                \Yii::info("Mengirim email penolakan ke: {$model->email} untuk kode {$model->kode_permohonan}", __METHOD__);

                EmailService::send(
                    $model->email,
                    'Permohonan Informasi Anda Ditolak',
                    'permohonan-ditolak', // nama view di @app/mail/permohonan-ditolak.php
                    [
                        'nama' => $nama,
                        'alasan' => $model->alasan_penolakan,
                        'kodePermohonan' => $model->kode_permohonan,
                    ],
                );
            }
        });

        // Tambahkan event lainnya jika dibutuhkan
        Event::on(KeberatanInformasi::class, KeberatanInformasi::EVENT_AFTER_INSERT, function ($event) {
            /** @var KeberatanInformasi $model */
            $model = $event->sender;

            Notification::createNotif(
                'tindak_lanjut',
                '1 Pengajuan keberatan informasi publik baru dengan kode #' . $model->kode_keberatan,
                '/keberatan/view?id='.$model->id
            );
        });

        
    }
}
