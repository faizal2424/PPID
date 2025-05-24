<?php

use yii\widgets\DetailView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\HtmlPurifier;

/** @var yii\web\View $this */
/** @var app\models\Berita $model */

$this->title = $model->judul;
$this->params['breadcrumbs'][] = ['label' => 'Berita', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="card card-primary card-outline shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title"><i class="fas fa-eye"></i> Detail Berita</h3>
        <div>
            <?= Html::a('<i class="fas fa-edit"></i> Edit', ['update', 'uuid' => $model->uuid], ['class' => 'btn btn-sm btn-warning']) ?>
            <?= Html::a('<i class="fas fa-trash"></i> Hapus', ['delete', 'uuid' => $model->uuid], [
                'class' => 'btn btn-sm btn-danger',
                'data' => [
                    'confirm' => 'Yakin ingin menghapus berita ini?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="card-body">
        <h4 class="text-primary font-weight-bold"><?= Html::encode($model->judul) ?></h4>

        <p class="text-muted mb-1">
            <i class="fas fa-newspaper"></i> <?= ucfirst($model->status) ?>
            &nbsp;&bull;&nbsp;
            <i class="fas fa-calendar-alt"></i> <?= Yii::$app->formatter->asDatetime($model->tanggal_publish) ?>
            &nbsp;&bull;&nbsp;
            <i class="fas fa-folder"></i> <?= Html::encode($model->kategori->nama ?? '-') ?>
            &nbsp;&bull;&nbsp;
            <i class="fas fa-tag"></i>
            <?= implode(', ', \yii\helpers\ArrayHelper::getColumn($model->tags, 'nama')) ?>
        </p>

        <?php if (!empty($model->highlight)): ?>
            <div class="alert alert-info mt-3">
                <strong>Highlight:</strong> <?= Html::encode($model->highlight) ?>
            </div>
        <?php endif; ?>

        <div class="mt-4">
            <?= HtmlPurifier::process($model->isi) ?>
        </div>

        <hr>

        <div class="row text-muted small mt-4">
            <div class="col-md-6">
                <strong>Status:</strong>
                <?php
                $statusClass = [
                    'published' => 'badge badge-success',   // hijau
                    'draft' => 'badge badge-warning',       // kuning
                    'archived' => 'badge badge-secondary',     // abu/muted
                ];
                $statusLabel = ucfirst($model->status);
                $statusCss = $statusClass[$model->status] ?? 'badge badge-light';
                ?>
                <span class="<?= $statusCss ?>"><?= $statusLabel ?></span>
            </div>
            <div class="col-md-6 text-right">
                <strong>SEO Keywords:</strong> <?= Html::encode($model->meta_keywords) ?>
            </div>
        </div>
    </div>

    <div class="card-footer">
        <?= Html::a('<i class="fas fa-arrow-left"></i> Kembali', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>
</div>

