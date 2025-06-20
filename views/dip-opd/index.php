<?php

use app\components\PpidHelper;
use app\models\DaftarInformasiPublik;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use kartik\select2\Select2;
use kartik\date\DatePicker;
use yii\helpers\ArrayHelper;
use app\models\Opd;
/** @var yii\web\View $this */
/** @var app\models\search\Dip $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Daftar Informasi Publik OPD');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="daftar-informasi-publik-index">
    <?php Pjax::begin(
    [
    'id' => 'dip-opd-pjax',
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
        'pjax' => true,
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
            'before' => Html::button('<i class="fas fa-plus"></i> Tambah DIP', [
                'value' => Url::to(['create']),
                'class' => 'btn btn-success openModal',
                'data-title' => 'Tambah '.$this->title,
            ]),
            'after' => false,
        ],
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],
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
                'visible' => (PpidHelper::isPpidStaff() || PpidHelper::isPpidUtama())
            ],
            
            [
                'attribute' => 'nama_dokumen',
                'format' => 'ntext',
                'contentOptions' => [
                    'style' => 'width: 300px; white-space: normal;', // Lebar kolom 300px, teks bisa melipat baris
                ],
                'headerOptions' => [
                    'style' => 'width: 300px;',
                    'class' => 'text-center',
                ],
            ],
            
            [
                'attribute' => 'tahun_dokumen',
                'label' => 'Tahun',
                'filterType' => GridView::FILTER_DATE,
                'filterWidgetOptions' => [
                    'pluginOptions' => [
                        'autoclose' => true,
                        'minViewMode' => 2, // Tahun saja
                        'format' => 'yyyy',
                        'todayHighlight' => true,
                    ],
                ],
                'filterInputOptions' => ['placeholder' => 'Pilih Tahun'],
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
                            return \yii\helpers\Html::a(
                                '<i class="text-danger far fa-file-pdf"></i> ' . $model->file_type,
                                ['download', 'uuid' => $model->uuid],
                                [
                                    'class' => 'btn btn-sm btn-default',
                                    'target' => '_blank',
                                    'data-pjax' => '0' // <== Ini penting
                                ]
                            );
                        }
                         return '<em>Tidak tersedia</em>';
                    } elseif ($model->tipe_dokumen === 'url') {
                        return \yii\helpers\Html::a('<i class="text-danger fas fa-globe"></i> link', $model->link_url, ['target' => '_blank']);
                    } else {
                        return '<em>Tidak diketahui</em>';
                    }
                },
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
                        return Html::a('<i class="fas fa-edit"></i> Ubah', '#', [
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
