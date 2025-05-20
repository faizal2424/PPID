<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\PermohonanInformasi $model */

$this->title = 'Permohonan '.$model->kode_permohonan;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Permohonan Informasi'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="permohonan-informasi-view">

    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        [
            'attribute' => 'opd_id',
            'value' => $model->opd->nama_opd ?? '(Tidak diketahui)',
        ],
        'metode',
        'kategori_permintaan',
        'nik',
        'nama_lengkap',
        [
            'attribute' => 'ktp_pribadi',
            'format' => 'raw',
            'value' => $model->ktp_pribadi ? Html::a('Lihat KTP', ['preview-ktp', 'uuid' => $model->uuid], [
                'target' => '_blank',
                'class' => 'btn btn-sm btn-primary'
            ]) : '(Belum ada file)',
        ],
        'alamat:ntext',
        'email:email',
        'telepon',
        'pekerjaan',
        'rincian_informasi:ntext',
        'tujuan_penggunaan:ntext',
        'cara_memperoleh',
        'salinan_informasi',
        'cara_mendapatkan',
        'status_verifikasi',
        
    ],
]) ?>

</div>

