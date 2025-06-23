<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\StringHelper;

?>

<h3><i class="fas fa-bell"></i> Semua Notifikasi</h3>

<div class="mb-3">
    <?= Html::a('<i class="fas fa-check-double"></i> Tandai Semua Dibaca', ['read-all'], [
        'class' => 'btn btn-success',
        'data-confirm' => 'Yakin ingin menandai semua notifikasi sebagai dibaca?',
        'data-method' => 'post'
    ]) ?>
</div>

<div class="row">
    <?php foreach ($notifications as $notif): ?>
        <div class="callout <?= $notif->isRead() ? 'callout-info' : 'callout-warning' ?> mb-3 p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong><i class="<?= \app\models\Notification::getNotificationIcon($notif->type) ?>"></i>
                        <?= Html::encode(ucwords(str_replace('_', ' ', $notif->type))) ?></strong>
                    <small class="text-muted ml-2">
                        <i class="far fa-clock"></i> <?= Yii::$app->formatter->asRelativeTime($notif->created_at) ?>
                    </small>
                </div>
                <span class="badge badge-<?= $notif->isRead() ? 'success' : 'warning' ?>">
                    <?= $notif->isRead() ? 'Dibaca' : 'Belum Dibaca' ?>
                </span>
            </div>
            <div class="mt-2">
                <?= Html::encode(StringHelper::truncateWords($notif->message, 20)) ?>
            </div>
            <div class="mt-2">
                <?= Html::a('<i class="fas fa-link"></i> Lihat Detail', ['notification/read', 'id' => $notif->id], [
                    'class' => 'btn btn-sm btn-outline-primary'
                ]) ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
