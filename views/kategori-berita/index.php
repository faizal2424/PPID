<?php

use app\models\KategoriBerita;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\search\KategoriBerita $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Kategori Berita';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="kategori-berita-index">


 <?php Pjax::begin(
    [
    'id' => 'kategori-berita-pjax',
    'enablePushState' => false,
    'enableReplaceState' => false,
    ]
    ); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'hover' => true,
        'striped' => true,
        'bordered' => true,
        'condensed' => true,
        'responsiveWrap' => false,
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
            'before' => Html::a('<i class="fas fa-plus"></i> Tambah Kategori', Url::to(['create']), [
                // 'value' => Url::to(['create']),
                'class' => 'btn btn-success', //tidak menggunakan modal
                'data-title' => 'Tambah '.$this->title,
            ]),
            'after' => false,
        ],
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],
            [
                'attribute' => 'parent_id',
                'value' => function ($model) {
                    return $model->parent ? $model->parent->nama : '-';
                },
                'filter' => \yii\helpers\ArrayHelper::map(KategoriBerita::find()->all(), 'id', 'nama'),
                'label' => 'Induk',
            ],
            'nama',
            'slug',
            
            [
                'class' => 'kartik\grid\ActionColumn',
                'urlCreator' => function ($action, KategoriBerita $model, $key, $index) {
                    return Url::to([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
