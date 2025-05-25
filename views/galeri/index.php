<?php

use yii\helpers\Html;
use kartik\grid\GridView;

$this->title = 'Galeri Kegiatan';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="agenda-kegiatan-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a('Tambah Kegiatan', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => new \yii\data\ActiveDataProvider([
            'query' => \app\models\AgendaKegiatan::find(),
            'pagination' => ['pageSize' => 10],
        ]),
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],
            'judul',
            [
                'attribute' => 'tanggal',
                'format' => ['date', 'php:d M Y'],
            ],
            [
                'attribute' => 'created_at',
                'format' => ['date', 'php:d M Y H:i'],
            ],
            [
                'class' => 'kartik\grid\ActionColumn',
                'template' => '{view} {update} {delete} {upload}',
                'buttons' => [
                    'upload' => function ($url, $model) {
                        return Html::a('<i class="fas fa-upload"></i>', ['upload-foto', 'id' => $model->id], [
                            'title' => 'Upload Foto',
                            'data-pjax' => '0',
                        ]);
                    },
                ],
            ],
        ],
        'responsive' => true,
        'hover' => true,
        'condensed' => true,
        'floatHeader' => true,
        'panel' => ['type' => 'primary', 'heading' => 'Daftar Agenda Kegiatan'],
    ]); ?>
</div>
