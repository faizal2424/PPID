<?php

use app\models\KeberatanInformasi;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use kartik\select2\Select2;
use kartik\daterange\DateRangePicker;
use yii\helpers\ArrayHelper;
/** @var yii\web\View $this */
/** @var app\models\search\KeberatanInformasi $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Keberatan Informasi');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="keberatan-informasi-index">

<?php Pjax::begin([
        'id' => 'keberatan-informasi-pjax',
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
            'after' => false,
        ],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'id_permohonan',
                'value' => 'permohonan.kode_permohonan', // atau informasi.nama jika pakai nama permohonan
                'filter' => \yii\helpers\ArrayHelper::map(
                    \app\models\PermohonanInformasi::find()->all(), 
                    'id', 
                    'kode_permohonan' // atau 'nama' kalau mau tampilkan nama
                ),
                'label' => 'Kode Permohonan',
            ],
            'kode_keberatan', 
            [
                'attribute' => 'created_at',
                'label' => 'Tanggal Pengajuan',
                'format' => ['date', 'php:d-m-Y H:i'],
                'filterType' => GridView::FILTER_DATE_RANGE,
                'filterWidgetOptions' => [
                    'presetDropdown' => true,
                    'convertFormat' => true,
                    'pluginOptions' => [
                        'locale' => ['format' => 'Y-m-d'],
                    ],
                ],
            ],

            [
                'attribute' => 'alasan',
                'format' => 'raw',
                'value' => fn($model) => '<ul><li>' . implode('</li><li>', $model->alasan) . '</li></ul>',
            ],
            'kronologi:ntext',
            [
                'attribute' => 'status',
                'format' => 'html',
                'value' => function ($model) {
                    switch ($model->status) {
                        case 'Diproses':
                            return '<span class="badge badge-warning">Diproses</span>';
                        case 'Selesai':
                            return '<span class="badge badge-success">Selesai</span>';
                        default:
                            return '<span class="badge badge-secondary">' . Html::encode($model->status) . '</span>';
                    }
                },
                'filter' => [
                    'Diproses' => 'Diproses',
                    'Selesai' => 'Selesai',
                ],
            ],
            [
                'class' => ActionColumn::class,
                'dropdown' => true,
                'headerOptions' => ['style' => 'max-width:5%; text-align: center;'],
                'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'],
                'template' => '{view}',
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-eye"></i> Periksa Permohonan',  Url::to(['view', 'id' => $model->id]), [
                            'class' => 'dropdown-item',
                            // 'value' => Url::to(['view', 'id' => $model->id]),
                            'data-title' => 'Detail data '.$this->title
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-edit"></i> Ubah', Url::to(['update', 'id' => $model->id]), [
                            'class' => 'dropdown-item',
                            // 'value' => Url::to(['update', 'id' => $model->id]),
                            'data-title' => 'Ubah data '.$this->title
                        ]);
                    },
                ],
                'urlCreator' => function ($action, $model, $key, $index) {
                    return Url::to([$action, 'id' => $model->id]);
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
