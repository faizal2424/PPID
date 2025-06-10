<?php

use app\models\PermohonanInformasi;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use kartik\select2\Select2;
use kartik\daterange\DateRangePicker;
use yii\helpers\ArrayHelper;
/** @var yii\web\View $this */
/** @var app\models\search\PermohonanInformasi $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Daftar Permohonan Informasi');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="permohonan-informasi-index">

    <?php Pjax::begin([
        'id' => 'permohonan-informasi-pjax',
        'enablePushState' => false,
        'enableReplaceState' => false,
        ]); ?>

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
        'toolbar' => [
            '{export}',
            '{toggleData}',
        ],
        'export' => [
        'fontAwesome' => true,
        'target' => GridView::TARGET_BLANK,
        'label' => '<i class="far fa-file-alt"></i> Export',
        'menuOptions' => ['class' => 'dropdown-menu dropdown-menu-right'],
        'filename' => 'Daftar_Perangkat_Daerah_' . date('Y-m-d'),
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
            'heading' => '<i class="fas fa-building"></i> '.$this->title,
            'before' => Html::a('<i class="fas fa-plus"></i> Input Permohonan ', Url::to(['create']), [
                'class' => 'btn btn-success', //tidak menggunakan modal
                'data-title' => 'Input '.$this->title,
            ]),
            'after' => false,
        ],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'opd_id',
                'value' => function ($model) {
                    return $model->opd->nama_opd ?? '(Tidak diketahui)';
                },
                'label' => 'OPD',
                'filter' => Select2::widget([
                    'model' => $searchModel,
                    'attribute' => 'opd_id',
                    'data' => ArrayHelper::map(\app\models\Opd::find()->orderBy('nama_opd')->all(), 'id', 'nama_opd'),
                    'options' => ['placeholder' => 'Semua OPD'],
                    'pluginOptions' => ['allowClear' => true],
                ]),
                'visible' =>!Yii::$app->user->can("ppid-dinas"),
            ],
            'kode_permohonan',
            [
                'attribute' => 'tanggal_permohonan',
                'format' => ['date', 'php:d-m-Y'],
                'filter' => DateRangePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'tanggal_permohonan',
                    'convertFormat' => true,
                    'pluginOptions' => [
                        'locale' => ['format' => 'Y-m-d'],
                        'autoUpdateInput' => false,
                    ],
                    'presetDropdown' => true,
                ]),
            ],
            'nama_lengkap',
            [
                'attribute' => 'rincian_informasi',
                'format' => 'ntext',
                'contentOptions' => ['style' => 'max-width: 300px; white-space: normal;'],
            ],
            [
                'attribute' => 'status_verifikasi',
                'format' => 'raw',
                'value' => function ($model) {
                    $status = $model->status_verifikasi;
                    switch ($status) {
                        case 'Diverifikasi':
                            return '<span class="badge badge-success">Diverifikasi</span>';
                        case 'Ditolak':
                            return '<span class="badge badge-danger">Ditolak</span>';
                        case 'Menunggu':
                            return '<span class="badge badge-warning">Dalam proses</span>';
                        default:
                            return $status;
                    }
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
                        $jawaban = $model->jawaban;

                        $route = $jawaban 
                            ? ['jawaban', 'uuid' => $model->uuid]
                            : ['view', 'uuid' => $model->uuid];

                        return Html::a(
                            '<i class="fas fa-eye"></i> Detail',
                            Url::to($route),
                            [
                                'class' => 'dropdown-item',
                                'data-title' => 'Detail data ' . $this->title,
                            ]
                        );
                    },

                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-edit"></i> Ubah', Url::to(['update', 'uuid' => $model->uuid]), [
                            'class' => 'dropdown-item ',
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
