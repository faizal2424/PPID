<?php

use leandrogehlen\treegrid\TreeGrid;
use yii\helpers\Html;
use kartik\grid\EditableColumn;
use yii\helpers\Url;
/** @var app\models\KategoriInformasi[] $models */

$this->title = 'Manajemen Kategori Informasi';
?>

<div class="kategori-informasi-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p><?= Html::a('Tambah Kategori', ['create'], ['class' => 'btn btn-success']) ?></p>

    <?= TreeGrid::widget([
        'dataProvider' => new \yii\data\ArrayDataProvider([
            'allModels' => $models,
            'pagination' => false,
        ]),
        'keyColumnName' => 'id',
        'parentColumnName' => 'parent_id',
        'parentRootValue' => 0, // atau null jika root adalah null
        'pluginOptions' => [
            'initialState' => 'collapsed',
        ],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'kode',
            'nama',
            'keterangan:ntext',
            'urutan',
           [
            'class' => 'yii\grid\ActionColumn',
            'template' => '{update} {delete}',
            'buttons' => [
                    'delete' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-trash-alt"></i>', Url::to(['delete', 'id' => $model->id]), [
                            'title' => 'Hapus',
                            'data-confirm' => 'Apakah Anda yakin ingin menghapus kategori ini beserta seluruh subkategorinya?',
                            'data-method' => 'post',
                            'data-pjax' => '0',
                            'class' => 'text-danger',
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-edit"></i>', Url::to(['update', 'id' => $model->id]), [
                            'title' => 'Ubah',
                            'class' => 'text-primary',
                        ]);
                    },
                ],
            ],

        ],
    ]); ?>
</div>
