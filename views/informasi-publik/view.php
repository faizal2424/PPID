<?php

use yii\helpers\Html;
use yii\bootstrap5\Tabs;
use yii\widgets\DetailView;
use yii\grid\GridView;  

/* @var $this yii\web\View */
/* @var $model app\models\InformasiPublik */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Informasi Publiks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <p>
                        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-danger',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this item?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </p>
                    <?= DetailView::widget([
                        'model' => $model,
                        'attributes' => [
                            'judul',
                            'kategori_enum',
                            'deskripsi:ntext',
                            'is_aktif:boolean',
                            [
                                'label' => 'URL Eksternal',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $url = $model->informasiDetail->url_eksternal ?? null;
                                    if ($url) {
                                        return Html::a($url, $url, ['target' => '_blank', 'rel' => 'noopener']);
                                    }
                                    return '-';
                                }
                            ]
                        ],
                    ]) ?>

                    <?php
                    if($model->parent_id !== NULL) {
                    echo Tabs::widget([
                        'items' => [
                            [
                                'label' => 'Detail Informasi',
                                'content' => DetailView::widget([
                                    'model' => $detail,
                                    'attributes' => [
                                        'penanggung_jawab',
                                        'tahun_penerbitan',
                                        'bentuk_informasi',
                                        'jangka_waktu',
                                        'jenis_media:ntext',
                                    ],
                                ]),
                                'active' => true,
                            ],
                            [
                                'label' => 'File Terkait',
                                'content' => GridView::widget([
                                    'dataProvider' => new \yii\data\ArrayDataProvider([
                                        'allModels' => $files,
                                    ]),
                                    'columns' => [
                                        'nama_file',
                                        'tanggal_terbit',
                                        [
                                            'attribute' => 'file_path',
                                            'format' => 'raw',
                                            'value' => function ($model) {
                                                return \yii\helpers\Html::a('Download', '/'.$model->file_path, ['target' => '_blank']);
                                            },
                                        ],
                                    ],
                                ]),
                            ],
                        ],
                    ]);
                }
                    ?>
                </div>
                <!--.col-md-12-->
            </div>
            <!--.row-->
        </div>
        <!--.card-body-->
    </div>
    <!--.card-->
</div>