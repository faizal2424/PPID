<?php

use app\models\HeroSlider;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\search\HeroSlider $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Hero Slider';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hero-slider-index">
    <?php Pjax::begin(
        [
            'id' => 'hero-slider-pjax',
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
            'filename' => $this->title . '_' . date('Y-m-d'),
            'showConfirmAlert' => false,
        ],
        'exportConfig' => [
            GridView::PDF => [
                'filename' => $this->title . '_' . date('Y-m-d'),
                'config' => [
                    'methods' => [
                        'SetHeader' => [''], // kosongkan header
                        'SetFooter' => [''], // kosongkan footer
                    ],
                ],
            ],
            GridView::EXCEL => [
                'filename' => $this->title . '_' . date('Y-m-d'),
            ],
        ],
        'panel' => [
            'type' => 'danger',
            'heading' => '<i class="fas fa-folder-open"></i> ' . $this->title,
            'before' => Html::a(
                '<i class="fas fa-plus"></i> Tambah Slider',
                Url::to(['create']),
                [
                    // 'value' => Url::to(['create']),
                    'class' => 'btn btn-success',
                    'data-title' => 'Tambah ' . $this->title,
                ]
            ),
            'after' => false,
        ],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'judul',
            [
                'attribute' => 'status',
                'filter' => [
                    'aktif' => 'Aktif',
                    'arsip' => 'Arsip',
                ],
                'filterInputOptions' => [
                    'class' => 'form-select',
                    'prompt' => 'Semua Status',
                ],
                'value' => function ($model) {
                    return ucfirst($model->status);
                }
            ],
            'sort_order',
            [
                'attribute' => 'image_path',
                'label' => 'Preview',
                'format' => 'html',
                'value' => function ($model) {
                    return
                        Html::img(Yii::getAlias('@web/' . $model->image_path), [
                            'style' => 'max-height: 80px; max-width: 100%; border-radius: 4px;',
                            'alt' => 'Gambar Slider'
                        ]);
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
                        return Html::a('<i class="fas fa-eye"></i> Detail', Url::to(['view', 'id' => $model->id]), [
                            'class' => 'dropdown-item',
                            // 'value' => Url::to(['view', 'id' => $model->id]),
                            'data-title' => 'Detail data ' . $this->title
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-edit"></i> Ubah', Url::to(['update', 'id' => $model->id]), [
                            'class' => 'dropdown-item',
                            // 'value' => Url::to(['update', 'id' => $model->id]),
                            'data-title' => 'Ubah data ' . $this->title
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