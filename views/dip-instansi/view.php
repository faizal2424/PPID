<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\InformasiPublikInstansi $model */

$this->title = $model->judul;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Informasi Publik Instansi'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="informasi-publik-instansi-view">

    <h1><?= Html::encode($this->title) ?></h1>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'attribute' => 'kategori_id',
                'label' => 'Kategori',
                'value' => function ($model) {
                    return $model->kategori ? Html::encode($model->kategori->nama) : '<span class="text-muted">Tidak ada kategori</span>';
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'sub_kategori_id',
                'label' => 'Sub Kategori',
                'value' => function ($model) {
                    return $model->subKategori ? Html::encode($model->subKategori->nama) : '<span class="text-muted">Tidak ada sub kategori</span>';
                },
                'format' => 'raw',
            ],
            'judul',
            'isi_informasi:ntext',
            'pejabat_menguasai',
            'penanggung_jawab',
            'waktu_pembuatan',
            [
                'attribute' => 'bentuk_informasi',
                'label' => 'Bentuk Informasi',
                'value' => function ($model) {
                    $items = explode(',', $model->bentuk_informasi);
                    if (empty($items) || $model->bentuk_informasi === '') {
                        return '<span class="text-muted">Tidak ada data</span>';
                    }
                    $listItems = array_map(function ($item) {
                        return '<li><i class="fas fa-check-circle" style="margin-right: 5px;"></i> ' . Html::encode(trim($item)) . '</li>';
                    }, $items);
                    return '<ul style="list-style: none; padding-left: 0;">' . implode('', $listItems) . '</ul>';
                },
                'format' => 'raw',
            ],
            'waktu_penyimpanan',
            [
                'attribute' => 'jenis_media',
                'label' => 'Jenis Media',
                'value' => function ($model) {
                    $items = explode(',', $model->jenis_media);
                    if (empty($items) || $model->jenis_media === '') {
                        return '<span class="text-muted">Tidak ada media</span>';
                    }
                    $listItems = array_map(function ($item) {
                        $trimmedItem = trim($item);
                        // Check if the item is a valid URL
                        $isUrl = filter_var($trimmedItem, FILTER_VALIDATE_URL);
                        $content = $isUrl
                            ? Html::a(Html::encode($trimmedItem), $trimmedItem, [
                                'target' => '_blank',
                                'rel' => 'noopener noreferrer',
                            ])
                            : Html::encode($trimmedItem);
                        return '<li><i class="fas fa-globe" style="color: green; margin-right: 5px;"></i> ' . $content . '</li>';
                    }, $items);
                    return '<ul style="list-style: none; padding-left: 0;">' . implode('', $listItems) . '</ul>';
                },
                'format' => 'raw',
            ],
        ],
    ]) ?>

</div>
