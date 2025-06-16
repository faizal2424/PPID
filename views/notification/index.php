<?php use yii\helpers\Html; 
use yii\helpers\Url; 
?>

<h3>Semua Notifikasi</h3>
<div class="mb-3">
    <?= Html::a('Tandai Semua Dibaca', ['read-all'], [
        'class' => 'btn btn-success',
        'data-confirm' => 'Yakin ingin menandai semua notifikasi sebagai dibaca?',
        'data-method' => 'post'
    ]) ?>
</div>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Tipe</th>
            <th>Waktu</th>
            <th>Pesan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($notifications as $notif): ?>
            <tr>
                <td><?= Html::encode($notif->type) ?></td>
                <td><?= Yii::$app->formatter->asDatetime($notif->created_at) ?></td>
                <td><?= Html::encode($notif->message) ?></td>
                <td>
                    <?= $notif->is_read ? '<span class="badge badge-success">Dibaca</span>' : '<span class="badge badge-warning">Belum Dibaca</span>' ?>
                </td>
                <td>
                    <?php if (!$notif->is_read): ?>
                        <?= Html::a('Tandai Dibaca', ['read', 'id' => $notif->id], ['class' => 'btn btn-sm btn-primary']) ?>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
