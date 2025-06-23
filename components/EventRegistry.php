<?php 
namespace app\components;

use yii\base\Event;
use app\models\PermohonanInformasi;
use app\models\KeberatanInformasi;
use app\models\Notification;
use Yii;
use app\components\EmailService;
use app\components\PpidHelper;
use yii\helpers\Url;
class EventRegistry
{
   public static function register()
    {
        // Saat permohonan informasi publik dibuat
        Event::on(PermohonanInformasi::class, PermohonanInformasi::EVENT_AFTER_INSERT, function ($event) {
            /** @var PermohonanInformasi $model */
            $model = $event->sender;
            $opdIds = [];

            if (!Yii::$app->user->isGuest) {
                $user = Yii::$app->user->identity;

                // Cek apakah user adalah ppid-dinas
                if (Yii::$app->authManager->checkAccess($user->id, 'ppid-dinas')) {
                    $opdIds = [$user->profile->opd_id]; // dari relasi profil
                    $roles = ['ppid-utama', 'ppid-staff'];
                }

                // Cek apakah user adalah ppid-staff
                elseif (Yii::$app->authManager->checkAccess($user->id, 'ppid-staff')) {
                    // OPD diambil dari input model
                    if ($model->opd_id) {
                        $decoded = json_decode($model->opd_id, true); // hasil: ['13', '26', '15']
                        if (is_array($decoded)) {
                            $opdIds = array_map('intval', $decoded); // hasil: [13, 26, 15]
                        }
                        $roles = ['ppid-utama', 'ppid-staff', 'ppid-dinas'];
                    } else {
                        $roles = ['ppid-utama', 'ppid-staff'];
                    }
                }

                // (Jika bukan keduanya, biarkan $opdIds kosong/null)
            }
            // sent email ke Pemohon setelah berhasil create
            $nama = $model->nama_lengkap ?: ($model->nama_lembaga ?: $model->nama_kelompok);
            
            Notification::add(
                'permohonan',
                $model->id,
                $roles,
                $opdIds, // <<-- otomatis berdasarkan role
                'Permohonan baru ( '. $model->kode_permohonan.' ) ',
                'menunggu',
                true,
                Url::to(['/permohonan-informasi/update', 'uuid' => $model->uuid])
            );
        

            \Yii::info("Mengirim email permohonan diterima ke: {$model->email} untuk kode {$model->kode_permohonan}", __METHOD__);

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

            // Cek apakah notifikasi sudah ada untuk type & source ini
                $existingNotif = Notification::find()
                ->where(['type' => 'permohonan', 'id_source' => $model->id])
                ->exists();

            if ($existingNotif) {
                return; // Sudah ada notifikasi sebelumnya, tidak perlu kirim ulang
            }

            $opdIds = [];
            $roles = [];

            if (!Yii::$app->user->isGuest) {
                $user = Yii::$app->user->identity;

                if (Yii::$app->authManager->checkAccess($user->id, 'ppid-dinas')) {
                    $opdIds = [$user->profile->opd_id]; // Ambil dari relasi profil
                    $roles = ['ppid-utama', 'ppid-staff'];
                } elseif (Yii::$app->authManager->checkAccess($user->id, 'ppid-staff')) {
                    // Cek apakah inputan opd_id ada
                    if ($model->opd_id) {
                        $decoded = is_string($model->opd_id) ? json_decode($model->opd_id, true) : $model->opd_id;
                        if (is_array($decoded)) {
                            $opdIds = array_map('intval', $decoded);
                        }
                    }
                    $roles = ['ppid-utama', 'ppid-staff', 'ppid-dinas'];
                }
            }

            // Kirim notifikasi jika opd_id tersedia
            if (!empty($opdIds)) {
                Notification::add(
                    'permohonan',
                    $model->id,
                    $roles,
                    $opdIds,
                    'Permohonan diperbarui ( ' . $model->kode_permohonan . ' ).',
                    'diproses',
                    true,
                    Url::to(['/permohonan-informasi/update', 'uuid' => $model->uuid]) // Tanpa host
                );
            }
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
        });

        // Tambahkan event lainnya jika dibutuhkan
        Event::on(KeberatanInformasi::class, KeberatanInformasi::EVENT_AFTER_INSERT, function ($event) {
            /** @var KeberatanInformasi $model */
            $model = $event->sender;
            // send notification
        });

        
    }
}
