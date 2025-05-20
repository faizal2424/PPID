<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\DokumenInformasiPublik $model */

$this->title = $model->nama_dokumen;
$this->params['breadcrumbs'][] = ['label' => 'Dokumen Informasi Publik', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="dokumen-informasi-publik-view">

<!-- Tombol kembali ke index -->
<div class="mb-3">
    <?= \yii\helpers\Html::a('<i class="fas fa-arrow-left"></i> Kembali', ['index'], ['class' => 'btn btn-secondary']) ?>
</div>

<?= DetailView::widget([
    'model' => $model,
    'mode' => DetailView::MODE_VIEW,
    'condensed' => false,
    'hover' => true,
    'panel' => [
        'heading' => '<i class="fas fa-file-alt"></i> Detail Dokumen',
        'type' => DetailView::TYPE_PRIMARY,
    ],
    'buttons1' => '', // sembunyikan tombol Edit, Delete, Save, View
    'buttons2' => '', // sembunyikan tombol Save, Reset di bawah
    'attributes' => [
        [
            'columns' => [
                [
                    'label' => 'Dokumen',
                    'format' => 'raw',
                    'value' => function () use ($model) {
                        return $model->nama_dokumen . '<br><small>' . nl2br(Html::encode($model->keterangan_dokumen)) . '</small>';
                    },
                    'columnOptions' => ['colspan' => 2],
                ],
            ],
        ],
        [
            'columns' => [
                [
                    'label' => 'Organisasi',
                    'attribute' => 'fk_opd',
                    'format' => 'raw',
                    'value' => $model->fkOpd ? Html::encode($model->fkOpd->nama_opd) : '<em>(tidak tersedia)</em>',
                ],
                [
                    'label' => 'Jenis Informasi',
                    'attribute' => 'kategori_id',
                    'format' => 'raw',
                    'value' => $model->kategori ? Html::encode($model->kategori->nama) : '<em>(tidak tersedia)</em>',
                ],
            ]
        ],
        [
            'columns' => [
          
                [
                    'attribute' => 'tipe_dokumen',
                    'format' => 'raw',
                    'value' => function () use ($model) {
                        if ($model->tipe_dokumen === 'file' && $model->file_core) {
                            return Html::encode($model->file_type);
                        } elseif ($model->tipe_dokumen === 'url') {
                            return Html::a(
                                '<i class="text-primary fas fa-globe"></i> Lihat Tautan',
                                Html::encode($model->link_url),
                                ['target' => '_blank']
                            );
                        }
                        return '<em>Tidak tersedia</em>';
                    },
                ],
            ]
        ],
        [
            'columns' => [
                [
                    'attribute' => 'file_size',
                    'visible' => $model->tipe_dokumen === 'file',
                    'value' => function () use ($model) {
                        if (!$model->file_size) return null;
                        $size = $model->file_size;
                        if ($size >= 1048576) {
                            return round($size / 1048576, 1) . ' MB';
                        } elseif ($size >= 1024) {
                            return round($size / 1024, 1) . ' KB';
                        } else {
                            return $size . ' B';
                        }
                    },
                ],
            ]
        ],
        [
            'columns' => [
                [
                    'attribute' => 'jumlah_view',
                    'format' => 'raw',
                    'value' => Html::encode($model->jumlah_view) . 'x dilihat',
                    'visible' => ($model->tipe_dokumen === 'file' && $model->file_core)
                ],
            ]
        ],
        
        [
            'columns' => [
                [
                    'attribute' => 'jumlah_download',
                    'label' => 'Lihat detil informasi',
                    'visible' => ($model->tipe_dokumen === 'file' && $model->file_core),
                    'format' => 'raw',
                    'value' =>  Html::a(
                        '<i class="text-danger fas fa-download"></i> ' . 'Lihat file',
                        ['download', 'uuid' => $model->uuid],
                        ['class' => 'btn btn-sm btn-outline-secondary', 'target' => '_blank']
                    )
                    // .' '. $model->jumlah_download.' x diunduh',
                ],
            ]
        ],
        
    ],
]) ?>

<?php if ($model->tipe_dokumen === 'file' && $model->file_core): ?>
    <div class="mt-4">
        <h4><i class="fas fa-eye"></i> Pratinjau Dokumen</h4>
        <div class="embed-responsive embed-responsive-4by3" style="border:1px solid #ccc; border-radius: 6px; overflow: hidden;">
            <iframe 
                class="embed-responsive-item" 
                src="<?= \yii\helpers\Url::to(['download', 'uuid' => $model->uuid]) ?>#toolbar=0&navpanes=0&scrollbar=0" 
                width="100%" 
                height="600px" 
                frameborder="0"
                allowfullscreen>
            </iframe>
        </div>
    </div>
<?php endif; ?>

</div>
