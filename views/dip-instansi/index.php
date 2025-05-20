<?php

use app\models\InformasiPublikInstansi;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use kartik\depdrop\DepDrop;
/** @var yii\web\View $this */
/** @var app\models\search\DipInstansi $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Daftar Informasi Publik Instansi');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="informasi-publik-instansi-index">

<?php Pjax::begin(
    [
    'id' => 'dip-instansi-pjax',
    'enablePushState' => false,
    'enableReplaceState' => false,
    ]
    ); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'hover' => true,
        'bordered' => true,
        'striped' => false,
        'condensed' => true,
        'responsive' => true,
        'resizableColumns' => true,
        'persistResize' => true,
        'pjax' => false,
        'pjaxSettings' => [
            'neverTimeout' => true,
        ],
        'toolbar' => [
            '{export}',
            '{toggleData}',
        ],
        'export' => [
        'fontAwesome' => true,
        'target' => GridView::TARGET_BLANK,
        'label' => '<i class="far fa-file-alt"></i> Export',
        'menuOptions' => ['class' => 'dropdown-menu dropdown-menu-right'],
        'filename' => $this->title.'_'. date('Y-m-d'),
        'showConfirmAlert' => false,
        ],
        'exportConfig' => [
            GridView::PDF => [
                'filename' => $this->title.'_' . date('Y-m-d'),
                'config' => [
                    'methods' => [
                        'SetHeader' => [''], // kosongkan header
                        'SetFooter' => [''], // kosongkan footer
                    ],
                ],
            ],
            GridView::EXCEL => [
                'filename' => $this->title.'_' . date('Y-m-d'),
            ],
        ],
        'panel' => [
            'type' => 'danger',
            'heading' => '<i class="fas fa-folder-open"></i> '.$this->title,
            'before' => Html::a('<i class="fas fa-plus"></i> Tambah DIP', Url::to(['create']), [
                // 'value' => Url::to(['create']),
                'class' => 'btn btn-success', //tidak menggunakan modal
                'data-title' => 'Tambah '.$this->title,
            ]),
            'after' => false,
        ],
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],
            [
                'attribute' => 'kategori_id',
                'label' => 'Kategori',
                'value' => function ($model) {
                    return $model->kategori ? $model->kategori->nama : '-';
                },
                'filter' => Select2::widget([
                    'model' => $searchModel,
                    'attribute' => 'kategori_id',
                    'data' => \yii\helpers\ArrayHelper::map(
                         \app\models\KategoriInformasi::find()->where(['parent_id' => 0])->all(),
                        'id',
                        'nama'
                    ),
                    'options' => [
                        'id' => 'kategori-id',
                        'placeholder' => 'Pilih Kategori',
                        'data-pjax' => 0, // ← ini penting
                    ],
                    'pluginOptions' => ['allowClear' => true],
                ]),
                'group' => true, // ← Aktifkan grouping berdasarkan kategori
            ],
            [
                'attribute' => 'sub_kategori_id',
                'label' => 'Sub Kategori',
                'value' => function ($model) {
                    return $model->subKategori ? $model->subKategori->nama : '-';
                },
                'filter' => Select2::widget([
                    'model' => $searchModel,
                    'attribute' => 'sub_kategori_id',
                    'data' => \yii\helpers\ArrayHelper::map(
                         \app\models\KategoriInformasi::find()->where(['<>', 'parent_id', 0])->all(),
                        'id',
                        'nama'
                    ),
                    'options' => [
                        'id' => 'sub-kategori-id',
                        'placeholder' => 'Pilih Sub Kategori',
                        'data-pjax' => 0, // ← ini penting
                    ],
                    'pluginOptions' => ['allowClear' => true],
                ]),
                
            ],
            [
                // 'label' => 'Judul',
                'attribute' => 'judul',
                'format' => 'raw',
                'value' => function ($model) {
                    $url = \yii\helpers\Url::to(['view', 'uuid' => $model->uuid]);
                    $judul = \yii\helpers\Html::a(
                        \yii\helpers\Html::encode($model->judul),
                        "#",
                        [
                            'value' => $url,
                            'class' => 'openModal',
                            'data-title' => 'Detail data '.$this->title
                        ]
                    );
                    $isi = '<br><small>' . nl2br(\yii\helpers\Html::encode($model->isi_informasi)) . '</small>';
                    return $judul . $isi;
                },
                'contentOptions' => [
                    'class' => 'align-top text-center',
                ],
                'headerOptions' => [
                    'class' => 'text-center',
                    // 'style' => 'width: 25%;',
                ],
            ],
            
            [
                'label' => 'Informasi Detail',
                'format' => 'raw',
                'value' => function ($model) {
                    return
                        '<div style="margin-top: 8px;"><strong>Pejabat Menguasai:</strong> <br>' .
                        '<i class="far fa-check-circle"></i> '.Html::encode($model->pejabat_menguasai) . '</div>' .
                        '<div><strong>Penanggung Jawab:</strong> <br>' .
                            '<i class="far fa-check-circle"></i> '.Html::encode($model->penanggung_jawab) . '</div>' .
                        '<div><strong>Waktu Pembuatan:</strong> <br>' .
                            '<i class="far fa-calendar-alt"></i> '.Html::encode($model->waktu_pembuatan) . '</div>';
                },
                'contentOptions' => [
                    'class' => 'align-top text-ledt',
                ],
                'headerOptions' => [
                    'class' => 'text-center',
                    'style' => 'width: 25%;',
                ],
            ],
            'waktu_penyimpanan',
            [
                'label' => 'Bentuk Informasi & Jenis Media',
                'format' => 'raw',
                'value' => function ($model) {
                    // === Bentuk Informasi ===
                    $bentukItems = explode(',', $model->bentuk_informasi);
                    $bentukList = array_map(function ($item) {
                        return '<li><i class="far fa-check-circle"></i> ' . Html::encode(trim($item)) . '</li>';
                    }, $bentukItems);
                    $bentukHtml = '<strong>Bentuk Informasi</strong><ul style="list-style: none; padding-left: 0;">' . implode('', $bentukList) . '</ul>';
            
                    // === Jenis Media ===
                    $mediaItems = explode(',', $model->jenis_media);
                    $mediaList = array_map(function ($item) {
                        $trimmedItem = trim($item);
                        $link = Html::a(Html::encode($trimmedItem), $trimmedItem, [
                            'target' => '_blank',
                            'rel' => 'noopener noreferrer',
                        ]);
                        return '<li><i class="fas fa-globe" style="color: green; margin-right: 5px;"></i> ' . $link . '</li>';
                    }, $mediaItems);
                    $mediaHtml = '<strong>Jenis Media</strong><ul style="list-style: none; padding-left: 0;">' . implode('', $mediaList) . '</ul>';
            
                    // === Gabungkan HTML ===
                    return $bentukHtml . $mediaHtml;
                },
                'headerOptions' => ['style' => 'width: 300px; text-align: center;'],
                'contentOptions' => ['class' => 'text-left'],
            ],
            
            [
                'class' => ActionColumn::class,
                'dropdown' => true,
                'headerOptions' => ['style' => 'max-width:5%; text-align: center;'],
                'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'],
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-eye"></i> Detail', '#', [
                            'class' => 'dropdown-item openModal',
                            'value' => Url::to(['view', 'uuid' => $model->uuid]),
                            'data-title' => 'Detail data '.$this->title
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-edit"></i> Ubah', Url::to(['update', 'uuid' => $model->uuid]), [
                            'class' => 'dropdown-item openModal',
                            // 'value' => Url::to(['update', 'uuid' => $model->uuid]),
                            'data-title' => 'Ubah data '.$this->title
                        ]);
                    },
                ],
                'urlCreator' => function ($action, $model, $key, $index) {
                    return Url::to([$action, 'uuid' => $model->uuid]);
                },
                'deleteOptions' => [
                    'title' => 'Hapus',
                    'data-toggle' => 'tooltip',
                    'data-confirm' => 'Yakin ingin menghapus item ini?',
                    'data-method' => 'post',
                ],
                'dropdownButton' => [
                    'class' => 'btn btn-info btn-sm dropdown-toggle',
                    'label' => 'Actions',
                ],
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
