<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\AgendaKegiatan $model */

$this->title = $model->judul;
$this->params['breadcrumbs'][] = ['label' => 'Agenda Kegiatan', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

\yii\web\YiiAsset::register($this);
?>

<div class="agenda-kegiatan-view">

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><?= Html::encode($this->title) ?></h4>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <?= Html::a('Kembali', ['index'], ['class' => 'btn btn-outline-secondary me-2']) ?>
                <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-outline-primary me-2']) ?>
                <?= Html::a('Hapus', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-outline-danger',
                    'data' => [
                        'confirm' => 'Yakin ingin menghapus data ini?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'judul',
                    'deskripsi:ntext',
                    'tanggal',
                ],
                'options' => ['class' => 'table table-bordered table-striped'],
            ]) ?>

            <?php if (!empty($model->fotos)): ?>
                <div class="mt-4">
                    <h5>Galeri Foto Kegiatan</h5>
                    <div class="row">
                        <?php foreach ($model->fotos as $foto): ?>
                            <div class="col-md-3 col-sm-4 col-6 mb-3">
                                <div class="card shadow-sm">
                                    <a href="<?= Yii::getAlias('@web') . '/' . $foto->file_path ?>" data-lightbox="galeri-kegiatan" data-title="<?= Html::encode($model->judul) ?>">
                                        <img src="<?= Yii::getAlias('@web') . '/' . $foto->file_path ?>" class="card-img-top img-fluid" style="height: 180px; object-fit: cover;" alt="Foto">
                                    </a>
                  
                                    <div class="card-body p-2 text-center">
                                        <?= Html::a('Hapus Foto', ['delete-foto', 'id' => $foto->id], [
                                            'class' => 'btn btn-sm btn-danger',
                                            'data' => [
                                                'confirm' => 'Yakin ingin menghapus foto ini?',
                                                'method' => 'post',
                                            ],
                                        ]) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info mt-4">
                    Belum ada foto yang diunggah untuk kegiatan ini.
                </div>
            <?php endif; ?>


        </div>
    </div>

</div>
