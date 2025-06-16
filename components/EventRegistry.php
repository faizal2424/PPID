<?php 
namespace app\components;

use yii\base\Event;
use app\models\PermohonanInformasi;
use app\models\KeberatanInformasi;
use app\models\Notification;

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
