<?php

use yii\helpers\Html;
use yii\bootstrap5\Tabs;
use yii\widgets\DetailView;
use yii\grid\GridView;  

/* @var $this yii\web\View */
/* @var $model app\models\InformasiPublik */

$this->title = $model->judul;
$this->params['breadcrumbs'][] = ['label' => 'Informasi Publik', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                     <p>
                        <?= Html::a('<i class="fas fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                        <?= Html::a('<i class="fas fa-arrow-left"></i> Kembali', \yii\helpers\Url::previous('informasi-publik-index') ?: ['index'], [
                            'class' => 'btn btn-secondary ml-2'
                        ]) ?>
                    </p>  
                    <?= DetailView::widget([
                        'model' => $model,
                        'attributes' => [
                            'judul',
                            'kategori_enum',
                            [
                                'attribute' => 'deskripsi',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return ($model->deskripsi);
                                },
                            ],

                            'is_aktif:boolean',
                            [
                                'label' => 'URL Eksternal',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $urls = $model->informasiDetail->url_eksternal ?? null;
                                    if (!$urls) {
                                        return '-';
                                    }

                                    $list = array_filter(array_map('trim', explode(',', $urls)));
                                    $html = '';
                                    foreach ($list as $url) {
                                        $html .= Html::a(Html::encode($url), $url, [
                                            'target' => '_blank',
                                            'rel' => 'noopener'
                                        ]) . '<br>';
                                    }
                                    return $html;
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