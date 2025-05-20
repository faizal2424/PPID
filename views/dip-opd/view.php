<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\DaftarInformasiPublik $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Daftar Informasi Publik'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="daftar-informasi-publik-view">

<?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        [
            'attribute' => 'fk_opd',
            'value' => $model->fkOpd->nama_opd ?? '<em>Tidak tersedia</em>',
            'format' => 'raw',
        ],
        'nama_dokumen:ntext',
        'tahun_dokumen',
        'dibuat_oleh',
        [
            'attribute' => 'tipe_dokumen',
            'value' => ucfirst($model->tipe_dokumen),
        ],
        [
            'attribute' => 'link_url',
            'format' => 'raw',
            'visible' => $model->tipe_dokumen === 'url',
            'value' => function ($model) {
                return \yii\helpers\Html::a($model->link_url, $model->link_url, ['target' => '_blank', 'data-pjax' => '0']);
            },
        ],
        [
            'attribute' => 'file_name',
            'format' => 'raw',
            'visible' => $model->tipe_dokumen === 'file',
            'value' => function ($model) {
                if ($model->file_core) {
                    return \yii\helpers\Html::a('<i class="fas fa-download text-danger"></i> ' . $model->file_name, ['download', 'uuid' => $model->uuid], [
                        'target' => '_blank',
                        'data-pjax' => '0',
                        'class' => 'btn btn-sm btn-outline-secondary',
                    ]);
                }
                return '<em>Tidak tersedia</em>';
            },
        ],
        [
            'attribute' => 'file_size',
            'visible' => $model->tipe_dokumen === 'file',
            'value' => function ($model) {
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
        [
            'attribute' => 'file_type',
            'visible' => $model->tipe_dokumen === 'file',
        ],
        [
            'attribute' => 'jumlah_download',
            'format' => 'raw',
            'visible' => $model->tipe_dokumen === 'file',
        ],
    ],
]) ?>


</div>
