<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\KeberatanInformasi $model */

$this->title = $model->kode_keberatan;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Keberatan Informasi'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>


<div class="keberatan-informasi-view">

    <div class="card shadow-sm border-primary mb-3">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detail Keberatan Informasi</h5>
        </div>

        <div class="card-body">

            <?= Html::a('⬅ Kembali', ['index'], ['class' => 'btn btn-secondary mb-3']) ?>
            <?php if ($model->status === 'Diproses') : ?>
                <?= Html::a('✔ Tandai Selesai', ['update-status', 'id' => $model->id], [
                    'class' => 'btn btn-success mb-3 ms-2',
                    'data' => [
                        'confirm' => 'Yakin ingin menandai keberatan ini sebagai selesai?',
                        'method' => 'post',
                    ],
                ]) ?>
            <?php endif; ?>
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function ($model) {
                            if ($model->status === 'Selesai') {
                                return '<span class="badge bg-success">Selesai</span>';
                            } elseif ($model->status === 'Diproses') {
                                return '<span class="badge bg-warning text-dark">Diproses</span>';
                            }
                            return '<span class="badge bg-secondary">' . Html::encode($model->status) . '</span>';
                        },
                    ],
                     [
                        'attribute' => 'created_at',
                        'label'=> 'Tanggal Pengajuan',
                        'value' => Yii::$app->formatter->asDate($model->created_at, 'php:d M Y H:i'),
                    ],
                    'kode_keberatan',
                    [
                        'label' => 'Kode Permohonan',
                        'attribute' => 'id_permohonan',
                        'value' => function ($model) {
                            return $model->permohonan->kode_permohonan ?? '-';
                        },
                    ],
                    [
                        'attribute' => 'alasan',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $alasanArray = is_array($model->alasan) ? $model->alasan : json_decode($model->alasan, true);
                            if (is_array($alasanArray) && !empty($alasanArray)) {
                                return '<ul class="mb-0 ps-3"><li>' . implode('</li><li>', $alasanArray) . '</li></ul>';
                            }
                            return '-';
                        },
                    ],
                    'kronologi:ntext',
                    [
                        'attribute' => 'upload_surat_keberatan',
                        'label' => 'Surat Keberatan',
                        'format' => 'raw',
                        'value' => $model->upload_surat_keberatan
                            ? Html::a('Lihat File', ['download', 'id' => $model->id, 'field' => 'upload_surat_keberatan'], ['class' => 'btn btn-sm btn-outline-primary', 'target' => '_blank'])
                            : '<span class="text-muted">Tidak ada file</span>',
                    ],
                    [
                        'attribute' => 'dikuasakan',
                        'value' => $model->dikuasakan ? 'Ya' : 'Tidak',
                    ],
                ],
            ]) ?>

            <?php if ($model->dikuasakan): ?>
                <hr>
                <h4 class="text-primary">Detail Kuasa</h4>
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        'nama_kuasa',
                        'alamat_kuasa:ntext',
                        'telepon_kuasa',
                        [
                            'attribute' => 'upload_identitas_kuasa',
                            'label' => 'KTP Kuasa',
                            'format' => 'raw',
                            'value' => $model->upload_identitas_kuasa
                                ? Html::a('Lihat Identitas', ['download', 'id' => $model->id, 'field' => 'upload_identitas_kuasa'], ['class' => 'btn btn-sm btn-outline-secondary', 'target' => '_blank'])
                                : '<span class="text-muted">Tidak ada file</span>',
                        ],
                        [
                            'attribute' => 'upload_surat_kuasa',
                            'label' => 'Surat Kuasa',
                            'format' => 'raw',
                            'value' => $model->upload_surat_kuasa
                                ? Html::a('Lihat Surat Kuasa', ['download', 'id' => $model->id, 'field' => 'upload_surat_kuasa'], ['class' => 'btn btn-sm btn-outline-secondary', 'target' => '_blank'])
                                : '<span class="text-muted">Tidak ada file</span>',
                        ],
                    ],
                ]) ?>
            <?php endif; ?>

        </div>
    </div>
</div>

