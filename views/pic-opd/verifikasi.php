<?php
use kartik\grid\GridView;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\models\Opd;
use yii\helpers\Html;


$this->title = 'Daftar PIC OPD Menunggu Verifikasi';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel, // <-- Tambahkan ini
            'responsive' => true,
            'hover' => true,
            'striped' => true,
            'condensed' => false,
            'bordered' => true,
            'summary' => false,
            'export' => false,
            'panel' => [
                'type' => GridView::TYPE_PRIMARY,
                'heading' => '<i class="fas fa-users"></i> ' . Html::encode($this->title),
                'footer' => false,
            ],
            'columns' => [
                    ['class' => 'kartik\grid\SerialColumn'],

                    [
                        'attribute' => 'name',
                        'label' => 'Nama PIC',
                        'filter' => true,
                    ],
                    [
                        'attribute' => 'nomor_wa_pic',
                        'label' => 'WA PIC',
                        'filter' => true,
                    ],
                    [
                        'attribute' => 'username',
                        'label' => 'Username',
                        'value' => 'user.username',
                        'filter' => true,
                    ],
                    [
                        'attribute' => 'nama_opd',
                        'label' => 'Nama OPD',
                        'value' => 'opd.nama_opd',
                        'filterType' => GridView::FILTER_SELECT2,
                        'filter' => ArrayHelper::map(Opd::find()->orderBy('nama_opd')->all(), 'nama_opd', 'nama_opd'),
                        'filterWidgetOptions' => [
                            'pluginOptions' => ['allowClear' => true],
                            'options' => ['placeholder' => 'Pilih OPD...'],
                        ],
                        'filterInputOptions' => ['id' => 'grid-nama-opd'],
                    ],

                    [
                        'attribute' => 'is_verified',
                        'label' => 'Status Verifikasi',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->is_verified
                                ? '<span class="badge badge-success">Terverifikasi</span>'
                                : '<span class="badge badge-warning">Belum</span>';
                        },
                        'filter' => [
                            1 => 'Terverifikasi',
                            0 => 'Belum',
                        ]
                    ],
                    [
                        'attribute' => 'verified_at',
                        'label' => 'Tanggal Verifikasi',
                        'format' => ['datetime', 'php:d-m-Y H:i'],
                        'contentOptions' => ['style' => 'white-space: nowrap;'],
                        'filter' => false,
                    ],
                [
                    'class' => 'kartik\grid\ActionColumn',
                    'template' => '{verifikasi} {batal}',
                    'buttons' => [
                        'verifikasi' => function ($url, $model) {
                            return !$model->is_verified
                                ? Html::a('<i class="fas fa-check"></i> Verifikasi', ['verifikasi-pic', 'id' => $model->user_id], [
                                    'class' => 'btn btn-sm btn-success',
                                    'data-method' => 'post',
                                    'data-confirm' => 'Yakin ingin memverifikasi PIC ini?',
                                ])
                                : '';
                        },
                        'batal' => function ($url, $model) {
                            return $model->is_verified
                                ? Html::a('<i class="fas fa-times"></i> Batal', ['batal-verifikasi-pic', 'id' => $model->user_id], [
                                    'class' => 'btn btn-sm btn-danger',
                                    'data-method' => 'post',
                                    'data-confirm' => 'Yakin ingin membatalkan verifikasi PIC ini?',
                                ])
                                : '';
                        },
                    ],
                    'hAlign' => 'center',
                ],
            ],
        ]); ?>
    </div>
</div>
