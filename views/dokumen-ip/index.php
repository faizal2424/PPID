<?php

use app\models\DokumenInformasiPublik;
use app\models\Opd;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
/** @var yii\web\View $this */
/** @var app\models\search\DokumenInformasiPublik $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Dokumen Informasi Publik';
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="dokumen-informasi-publik-index">
<?php Pjax::begin(
    [
    'id' => 'dokumen-ip-pjax',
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
            'before' => Html::button('<i class="fas fa-plus"></i> Tambah Dokumen', [
                'value' => Url::to(['create']),
                'class' => 'btn btn-success openModal', //tidak menggunakan modal
                'data-title' => 'Tambah '.$this->title,
            ]),
            'after' => false,
        ],
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],
            [
                'attribute' => 'tanggal_dibuat',
                'format' => 'raw',
                'value' => function ($model) {
                    $datetime = Yii::$app->formatter->asDatetime($model->tanggal_dibuat, 'php:d F Y H:i:s');
                    return '<i class="fa fa-clock"></i> ' . $datetime;
                },
                'contentOptions' => [
                    'class' => 'text-center align-middle',
                ],
                'headerOptions' => [
                    'class' => 'text-center',
                ],  
            ],
            
            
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
                'contentOptions' => [
                    'class' => 'text-center align-middle',
                ],
                'headerOptions' => [
                    'class' => 'text-center',
                ],
                'group' => true, // ← Aktifkan grouping berdasarkan kategori
            ],
            [
                'attribute' => 'fk_opd',
                'label' => 'Nama OPD',
                'value' => function ($model) {
                    return $model->fkOpd->nama_opd ?? '<em>Belum ditentukan</em>';
                },
                'filterType' => GridView::FILTER_SELECT2,
                'filter' => ArrayHelper::map(Opd::find()->orderBy(['nama_opd' => SORT_ASC])->all(), 'id', 'nama_opd'),
                'filterWidgetOptions' => [
                    'pluginOptions' => [
                        'allowClear' => true,
                        'placeholder' => 'Pilih OPD'
                    ],
                ],
                'filterInputOptions' => ['placeholder' => 'Pilih OPD', 'id' => 'grid-fk_opd'],
                'contentOptions' => [
                    'class' => 'text-center align-middle',
                ],
                'headerOptions' => [
                    'class' => 'text-center',
                ],
            ],
            [
                'label' => 'Judul',
                'attribute' => 'nama_dokumen',
                'format' => 'raw',
                'value' => function ($model) {
                    $url = \yii\helpers\Url::to(['view', 'uuid' => $model->uuid]);
                    $judul = \yii\helpers\Html::a(
                        \yii\helpers\Html::encode($model->nama_dokumen),
                        $url,
                        [
                            'style' => 'white-space: nowrap;',
                            'data-pjax' => '0', // Penting untuk menonaktifkan PJAX
                        ]
                    );
                    $keterangan = '<br><small>' . nl2br(\yii\helpers\Html::encode($model->keterangan_dokumen)) . '</small>';
                    return $judul . $keterangan;
                },
                'contentOptions' => [
                    'class' => 'text-center align-middle',
                    'style' => 'width:10%; white-space: nowrap;',
                ],
                'headerOptions' => [
                    'class' => 'text-center',
                    'style' => 'width:10%;',
                ],
            ],
            
            [
                'attribute' => 'tipe_dokumen',
                'format' => 'raw',
                'filter' => [
                    'file' => 'File',
                    'url' => 'Link URL',
                ],
                'value' => function ($model) {
                    if ($model->tipe_dokumen === 'file') {
                        if ($model->tipe_dokumen === 'file' && $model->file_core) {
                            return $model->file_type;
                        }
                         return '<em>Tidak tersedia</em>';
                    } elseif ($model->tipe_dokumen === 'url') {
                        return \yii\helpers\Html::a('<i class="text-danger fas fa-globe"></i> link', $model->link_url, ['target' => '_blank']);
                    } else {
                        return '<em>Tidak diketahui</em>';
                    }
                },
                'contentOptions' => [
                    'class' => 'text-center align-middle',
                ],
                'headerOptions' => [
                    'class' => 'text-center',
                ],
            ],
            [
                'attribute' => 'file_size',
                'label' => 'Ukuran File',
                'value' => function ($model) {
                    $size = $model->file_size;
                    if(!empty($size)){
                        if ($size >= 1073741824) {
                            return round($size / 1073741824, 2) . ' GB';
                        } elseif ($size >= 1048576) {
                            return round($size / 1048576, 2) . ' MB';
                        } elseif ($size >= 1024) {
                            return round($size / 1024, 2) . ' KB';
                        } else {
                            return $size . ' B';
                        }
                    } 
                    return '-';
                },
                'contentOptions' => [
                    'class' => 'text-center align-middle',
                ],
                'headerOptions' => [
                    'class' => 'text-center',
                ],
            ],
            [
                'class' => ActionColumn::class,
                'dropdown' => true,
                'headerOptions' => ['style' => 'max-width:5%; text-align: center;'],
                'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'],
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-eye"></i> Detail', Url::to(['view', 'uuid' => $model->uuid]), [
                            'class' => 'dropdown-item openModal',
                            // 'value' => Url::to(['view', 'uuid' => $model->uuid]),
                            'data-title' => 'Detail data '.$this->title
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::button('<i class="fas fa-edit"></i> Ubah', [
                            'class' => 'dropdown-item openModal',
                            'value' => Url::to(['update', 'uuid' => $model->uuid]),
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
