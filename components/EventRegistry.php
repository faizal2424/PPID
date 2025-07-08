<?php 
namespace app\components;

use yii\base\Event;
use app\models\PermohonanInformasi;
use app\models\KeberatanInformasi;
use app\models\Notification;
use Yii;
use app\components\EmailService;
use app\components\PpidHelper;
use app\components\NotificationHelper;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\mail\MessageInterface;
class EventRegistry
{
   public static function register()
    {
        // Saat permohonan informasi publik dibuat
        Event::on(PermohonanInformasi::class, PermohonanInformasi::EVENT_AFTER_INSERT, function ($event) {
            /** @var PermohonanInformasi $model */
            $model = $event->sender;
            
            NotificationHelper::handlePermohonanInsert($model);
            
            \Yii::info("Mengirim email permohonan diterima ke: {$model->email} untuk kode {$model->kode_permohonan}", __METHOD__);
              // sent email ke Pemohon setelah berhasil create
            $nama = $model->nama_lengkap ?: ($model->nama_lembaga ?: $model->nama_kelompok);
            
            EmailService::send(
                    $model->email,
                    'Permohonan Informasi Anda Diterima',
                    'permohonan-terkirim',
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

            // set notifikation
            NotificationHelper::handlePermohonanUpdated($model);

            // Cek apakah 'status_verifikasi' berubah dan nilainya sekarang 'Ditolak'
            if ($model->status_verifikasi === 'Ditolak') {
          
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

            if ($model->status_verifikasi === 'Disetujui') {
                
                $nama = $model->nama_lengkap ?: ($model->nama_lembaga ?: $model->nama_kelompok);
                $kode = $model->kode_permohonan;
                // Kumpulkan semua lampiran dari jawabanOpd
                $lampiranFiles = [];
                foreach ($model->jawabanOpd as $jawaban) {
                    if ($jawaban->lampiran && $jawaban->status == 'Disetujui') {
                        $decoded = Json::decode($jawaban->lampiran);
                        if (is_array($decoded)) {
                            foreach ($decoded as $file) {
                                $fullPath = Yii::getAlias("@app/web/uploads/jawaban/{$file}");
                                if (file_exists($fullPath)) {
                                    $lampiranFiles[] = $fullPath;
                                } else {
                                    Yii::warning("File lampiran tidak ditemukan: $fullPath", __METHOD__);
                                }
                            }
                        }
                    }
                }

                \Yii::info("Mengirim email penolakan ke: {$model->email} untuk kode {$model->kode_permohonan}", __METHOD__);

               // Kirim email + lampiran
                EmailService::send(
                    $model->email,
                    'Permohonan Informasi Anda Disetujui',
                    'permohonan-disetujui', // view di @app/mail/permohonan-disetujui.php
                    [
                        'nama' => $nama,
                        'kodePermohonan' => $kode,
                    ],
                    [], // gunakan default from
                    $lampiranFiles // <-- lampiran dikirim di sini
                );
            }
        });

        // Tambahkan event lainnya jika dibutuhkan
        Event::on(KeberatanInformasi::class, KeberatanInformasi::EVENT_AFTER_INSERT, function ($event) {
            /** @var KeberatanInformasi $model */
            $model = $event->sender;
            // send notification
        });

        
    }
}
