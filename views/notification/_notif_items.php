<?php
use app\models\Notification;
use yii\helpers\Html;
use \yii\helpers\Url;
use app\components\PpidHelper;
?>

<?php foreach ($notifications as $notif): ?>
    <a href="<?= Url::to(['notification/read', 'id' => $notif->id]) ?>" class="dropdown-item">
        <i class="<?= Notification::getNotificationIcon($notif->type) ?> mr-2"></i>
        <?= Html::encode($notif->message) ?>
        <span class="float-left text-muted text-sm">
            <i class="far fa-clock"></i> <?= PpidHelper::toIndoRelative($notif->created_at) ?>
        </span>
    </a>
    <div class="dropdown-divider"></div>
<?php endforeach; ?>
    <a href="<?= Url::to(['/notification']) ?>" class="dropdown-item dropdown-footer">
        Lihat Semua Notifikasi
    </a>
    <?php if($unread > 0): ?>
    <div class="dropdown-divider"></div>
    <?= Html::a('Tandai Semua Dibaca', ['read-all'], [
        'class' => "dropdown-item dropdown-footer",
        'data-confirm' => 'Yakin ingin menandai semua notifikasi sebagai dibaca?',
        'data-method' => 'post'
    ]) ?>
    <?php endif; ?>
