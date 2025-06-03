<?php

use app\models\LaporanPpid;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
/** @var yii\web\View $this */
/** @var app\models\search\LaporanPpid $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Laporan PPID & Survei';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="laporan-ppid-index">
<?php Pjax::begin([
        'id' => 'laporan-ppid-pjax',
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
            'heading' => '<i class="fas fa-fas fa-chart-bar"></i> '.$this->title,
            'before' => Html::a('<i class="fas fa-plus"></i> Tambah Laporan', Url::to(['create']),[
                'class' => 'btn btn-success',
                'data-title' => 'Tambah '.$this->title,
            ]),
            'after' => false,
        ],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'category',
                'filter' => [
                    'laporan' => 'Laporan',
                    'survey' => 'Survey',
                ],
                'value' => function ($model) {
                    return ucfirst($model->category);
                },
                'format' => 'raw',
            ],
            'title',
            'slug',
            [
                'attribute' => 'year',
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
        
        // ✅ PREVIEW PDF
        [
            'attribute' => 'file_path',
            'format' => 'raw',
            'label' => 'Lihat PDF',
            'value' => function ($model) {
                if ($model->file_path) {
                    return Html::a('<i class="fas fa-file-pdf fa-lg text-danger"></i> Lihat',
                        Yii::getAlias('@web/' . $model->file_path),
                        ['target' => '_blank', 'data-pjax' => 0]
                    );
                }
                return '<span class="text-muted"><i class="fas fa-times"></i> Tidak Ada</span>';
            },
        ],

        // ✅ THUMBNAIL GAMBAR
        [
            'attribute' => 'cover_image',
            'format' => 'raw',
            'label' => 'Gambar',
            'value' => function ($model) {
                if ($model->cover_image) {
                    return Html::img(Url::to('@web/' . $model->cover_image), [
                        'width' => '70px',
                        'class' => 'img-thumbnail'
                    ]);
                }
                return '<span class="text-muted"><i class="fas fa-image"></i> Tidak Ada</span>';
            },
        ],

        // ✅ TOGGLE HIGHLIGHT
        [
            'attribute' => 'highlight',
            'format' => 'raw',
            'label' => 'Highlight',
            'value' => function ($model) {
                return $model->highlight
                    ? '<i class="fas fa-check-circle text-success"></i> Ya'
                    : '<i class="fas fa-times-circle text-secondary"></i> Tidak';
            },
            'filter' => [
                1 => 'Ya',
                0 => 'Tidak',
            ],
        ],
            [
                'attribute' => 'status',
                'filter' => [
                    'draft' => 'Draft',
                    'published' => 'Published',
                    'archived' => 'Archived',
                ],
                'value' => function($model) {
                    return ucfirst($model->status);
                }
            ],
            [
                'class' => ActionColumn::class,
                'dropdown' => true,
                'headerOptions' => ['style' => 'max-width:5%; text-align: center;'],
                'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'],
                'template' => '{update} {delete}',
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-eye"></i> Detail',  Url::to(['view', 'id' => $model->id]), [
                            'class' => 'dropdown-item openModal',
                            // 'value' => Url::to(['view', 'id' => $model->id]),
                            'data-title' => 'Detail data '.$this->title
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-edit"></i> Ubah', Url::to(['update', 'id' => $model->id]), [
                            'class' => 'dropdown-item openModal',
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
