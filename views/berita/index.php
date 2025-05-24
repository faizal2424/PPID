<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use app\models\KategoriBerita;
use yii\widgets\Pjax;
use kartik\select2\Select2;
use kartik\grid\ActionColumn;
use yii\helpers\Url;
/** @var yii\web\View $this */
/** @var app\models\search\BeritaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Daftar Berita';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="berita-index">

 
<?php Pjax::begin(
    [
    'id' => 'berita-pjax',
    'enablePushState' => false,
    'enableReplaceState' => false,
    ]
    ); ?>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'hover' => true,
        'condensed' => true,
        'responsiveWrap' => false,
        'resizableColumns' => false,
        'panel' => [
            'type' => 'primary',
            'heading' => '<i class="fas fa-folder-open"></i> '.$this->title,
            'before' => Html::a('<i class="fas fa-plus"></i> Tambah Berita', Url::to(['create']), [
                // 'value' => Url::to(['create']),
                'class' => 'btn btn-success', //tidak menggunakan modal
                'data-title' => 'Tambah '.$this->title,
            ]),
            'after' => false,
        ],
        'toolbar' => [
            ['content' =>
                Html::a('<i class="fas fa-sync"></i>', ['index'], ['class' => 'btn btn-outline-secondary', 'title' => 'Reset Grid'])
            ],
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
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

            'judul',
            [
                'attribute' => 'kategori_id',
                'value' => fn($model) => $model->kategori->nama ?? '-',
                'filterType' => GridView::FILTER_SELECT2,
                'filter' => ArrayHelper::map(KategoriBerita::find()->all(), 'id', 'nama'),
                'filterWidgetOptions' => [
                    'pluginOptions' => ['allowClear' => true],
                ],
                'filterInputOptions' => ['placeholder' => 'Pilih Kategori'],
            ],
            [
                'attribute' => 'highlight',
                'value' => fn($model) => $model->highlight,
                'width' => '120px',
            ],

            [
                'attribute' => 'status',
                'filterType' => GridView::FILTER_SELECT2,
                'filter' => [
                    'draft' => 'Draft',
                    'publish' => 'Publish',
                    'arsip' => 'Arsip',
                ],
                'filterWidgetOptions' => [
                    'pluginOptions' => ['allowClear' => true],
                ],
                'filterInputOptions' => ['placeholder' => 'Pilih Status'],
                'format' => 'html',
                'value' => function ($model) {
                    switch ($model->status) {
                        case 'published':
                            return '<span class="badge bg-success"><i class="fas fa-check-circle"></i> Publish</span>';
                        case 'draft':
                            return '<span class="badge bg-warning text-dark"><i class="fas fa-pencil-alt"></i> Draft</span>';
                        case 'archived':
                            return '<span class="badge bg-secondary"><i class="fas fa-archive"></i> Arsip</span>';
                        default:
                            return '<span class="badge bg-light text-dark">' . ucfirst($model->status) . '</span>';
                    }
                },
                'width' => '140px',
            ],
            [
                'attribute' => 'tanggal_publish',
                'format' => ['date', 'php:d M Y H:i'],
                'width' => '180px'
            ],
            // Tambahkan ini ke array 'columns'
            [
                'attribute' => 'tag',
                'label' => 'Cari Tag',
                'value' => function($model) {
                    return implode(', ', \yii\helpers\ArrayHelper::getColumn($model->tags, 'nama'));
                },
                'filter' => true,
            ],


            [
                'attribute' => 'meta_keywords',
                'label' => 'Meta Keywords',
                'value' => fn($model) => \yii\helpers\StringHelper::truncateWords($model->meta_keywords, 10),
            ],

            [
                'attribute' => 'isi',
                'label' => 'Preview Isi',
                'format' => 'ntext',
                'value' => fn($model) => \yii\helpers\StringHelper::truncate(strip_tags($model->isi), 100),
            ],
            [
                'label' => 'Thumbnail',
                'format' => 'html',
                'value' => function ($model) {
                    $thumbPath = Yii::getAlias('@webroot/uploads/thumbnails/' . $model->id . '.jpg');
                    $thumbUrl = Yii::getAlias('@web/uploads/thumbnails/' . $model->id . '.jpg');

                    if (file_exists($thumbPath)) {
                        return Html::img($thumbUrl, ['style' => 'width: 100px; height: auto;']);
                    }

                    return '<span class="text-muted">Belum ada</span>';
                },
                'contentOptions' => ['style' => 'width: 120px;'],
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
                            'class' => 'dropdown-item ',
                            // 'value' => Url::to(['view', 'uuid' => $model->uuid]),
                            'data-title' => 'Detail data '.$this->title
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-edit"></i> Ubah', Url::to(['update', 'uuid' => $model->uuid]), [
                            'class' => 'dropdown-item',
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
