<?php

use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use app\models\InformasiPublik;
use kartik\grid\ExpandRowColumn;
/* @var $this yii\web\View */
/* @var $searchModel app\models\search\InformasiPublik */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Informasi Publik';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container-fluid">

                    <?php Pjax::begin(
                    [
                    'id' => 'informasi-publik-pjax',
                    'enablePushState' => false,
                    'enableReplaceState' => false,
                    ]
                    ); ?>

                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'hover' => true,
                        'condensed' => false,
                        'bordered' => true,
                        'responsive' => true,
                        'summary' => 'Menampilkan {begin} - {end} dari {totalCount} data',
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
                            'before' => Html::a('<i class="fas fa-plus"></i> Tambah Informasi Publik', Url::to(['create']), [
                                // 'value' => Url::to(['create']),
                                'class' => 'btn btn-success', //tidak menggunakan modal
                                'data-title' => 'Tambah '.$this->title,
                            ]),
                            'after' => false,
                        ],
                        'columns' => [
                            ['class' => 'kartik\grid\SerialColumn'],
                            [
                                'class' => ExpandRowColumn::class,
                                'width' => '50px',
                                'value' => function ($model, $key, $index, $column) {
                                    return GridView::ROW_COLLAPSED;
                                },
                                'detail' => function ($model, $key, $index, $column) {
                                    return Yii::$app->controller->renderPartial('_grid_detail', ['model' => $model]);
                                },
                                'expandOneOnly' => true
                            ],
                            [
                                'attribute' => 'kategori_enum',
                                'filter' => [
                                    'Berkala' => 'Berkala',
                                    'Serta Merta' => 'Serta Merta',
                                    'Setiap Saat' => 'Setiap Saat',
                                    'Dikecualikan' => 'Dikecualikan',
                                ],
                                'label' => 'Kategori',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $kategori = $model->kategori_enum;
                                    switch ($kategori) {
                                        case 'Berkala':
                                            return '<span class="badge bg-info">Berkala</span>';
                                        case 'Serta Merta':
                                            return '<span class="badge bg-warning text-dark">Serta Merta</span>';
                                        case 'Setiap Saat':
                                            return '<span class="badge bg-success">Setiap Saat</span>';
                                        case 'Dikecualikan':
                                            return '<span class="badge bg-danger">Dikecualikan</span>';
                                        default:
                                            return '<span class="badge bg-light text-dark">-</span>';
                                    }
                                },
                                'group' => true,
                                'groupedRow' => false,
                            ],


                            [
                                'attribute' => 'parent_id',
                                'label' => 'Induk',
                                'value' => fn($model) => $model->parent ? $model->parent->judul : '-',
                                'group' => true, // 👈 Grouping berdasarkan induk
                                'groupedRow' => false, // tetap tampil di baris biasa
                            ],

                            [
                                'attribute' => 'judul',
                                'label' => 'Judul Informasi',
                                'format' => 'text',
                            ],
                            [
                                'attribute' => 'is_aktif',
                                'format' => 'raw',
                                'label' => 'Status',
                                'value' => function ($model) {
                                    return $model->is_aktif
                                        ? '<span class="badge bg-success">Aktif</span>'
                                        : '<span class="badge bg-secondary">Tidak Aktif</span>';
                                },
                                'filter' => [1 => 'Aktif', 0 => 'Tidak Aktif'],
                            ],

                            [
                                'class' => ActionColumn::class,
                                'dropdown' => true,
                                'headerOptions' => ['style' => 'max-width:5%; text-align: center;'],
                                'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'],
                                'template' => '{view} {update} {delete}',
                                'buttons' => [
                                    'view' => function ($url, $model, $key) {
                                        return Html::a('<i class="fas fa-eye"></i> Detail', Url::to(['view', 'id' => $model->id]), [
                                            'class' => 'dropdown-item',
                                            'data-title' => 'Detail data '.$this->title
                                        ]);
                                    },
                                    'update' => function ($url, $model, $key) {
                                        return Html::a('<i class="fas fa-edit"></i> Ubah', Url::to(['update', 'id' => $model->id]), [
                                            'class' => 'dropdown-item',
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
                        'pager' => [
                            'class' => '\yii\bootstrap4\LinkPager',
                        ],
                    ]); ?>

                    <?php Pjax::end(); ?>
</div>
