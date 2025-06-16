<?php 
namespace app\components;

use yii\base\Event;
use app\models\PermohonanInformasi;
use app\models\Notification;

class EventRegistry
{
    public static function register()
    {
        // Saat permohonan dibuat
        Event::on(PermohonanInformasi::class, PermohonanInformasi::EVENT_AFTER_INSERT, function ($event) {
            Notification::createNotif(
                'permintaan',
                '1 permintaan informasi publik baru',
                ['/permohonan-informasi/index']
            );
        });

        // Tambahkan event lain jika perlu
        // Event::on(ModelLain::class, ModelLain::EVENT_AFTER_INSERT, function ($event) { ... });
    }
}
