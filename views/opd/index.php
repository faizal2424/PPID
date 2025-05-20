<?php

use app\models\Opd;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\widgets\Pjax;

$this->title = Yii::t('app', 'Daftar Perangkat Daerah');
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="opd-index">

    <?php Pjax::begin([
        'id' => 'opd-pjax',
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
            'heading' => '<i class="fas fa-building"></i> '.$this->title,
            'before' => Html::button('<i class="fas fa-plus"></i> Tambah OPD', [
                'value' => Url::to(['create']),
                'class' => 'btn btn-success openModal',
                'data-title' => 'Tambah OPD / Unit Kerja',
            ]),
            'after' => false,
        ],
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],
            [
                'attribute' => 'jenis',
                'filter' => [
                    'SEKRETARIAT' => 'SEKRETARIAT',
                    'BADAN' => 'BADAN',
                    'DINAS' => 'DINAS',
                    'RSUD' => 'RSUD',
                    'SATPOL' => 'SATPOL',
                    'UNIT LAYANAN' => 'UNIT LAYANAN',
                    'KECAMATAN' => 'KECAMATAN',
                ], // Filter dropdown untuk jenis
                'value' => function ($model) {
                    return $model->jenis;
                },
            ],
            'nama_opd',
            'alamat:ntext',
            [
                'label' => 'Kontak',
                'attribute' => 'kontak', // dummy attribute, akan dipakai untuk filter
                'format' => 'raw',
                'value' => function ($model) {
                    $html = [];
            
                    // Phone
                    if (!empty($model->phone)) {
                        $html[] = '<i class="fas fa-phone-alt text-primary mr-1"></i>' . Html::encode($model->phone);
                    }
            
                    // WhatsApp
                    if (!empty($model->nomor_wa)) {
                        $number = preg_replace('/[^0-9]/', '', $model->nomor_wa);
                        if (strpos($number, '0') === 0) {
                            $number = '62' . substr($number, 1);
                        }
                        $message = rawurlencode("Hi {$model->nama_opd}");
                        $url = "https://wa.me/{$number}?text={$message}";
                        $icon = '<i class="fab fa-whatsapp" style="color:#25D366; margin-right: 5px;"></i>';
                        $html[] = Html::a($icon . Html::encode($model->nomor_wa), $url, [
                            'target' => '_blank',
                            'rel' => 'noopener',
                            'title' => 'Kirim pesan ke WhatsApp',
                        ]);
                    }
            
                    // Email
                    if (!empty($model->email)) {
                        $email = Html::encode($model->email);
                        $html[] = '<i class="fas fa-envelope text-danger mr-1"></i>' . Html::mailto($email, $email);
                    }
            
                    // Website
                    if (!empty($model->website)) {
                        $text = Html::encode($model->website);
                        $url = Html::encode($model->website);
                        $html[] = '<i class="fas fa-globe text-success mr-1"></i>' . Html::a($text, $url, [
                            'target' => '_blank',
                            'rel' => 'noopener',
                        ]);
                    }
            
                    return implode('<br>', $html) ?: '-';
                },
                'filterInputOptions' => ['class' => 'form-control', 'placeholder' => 'Cari telp/email/wa/web...'],
            ],
            
            [
                'class' => ActionColumn::class,
                'dropdown' => true,
                // 'dropdownOptions' => ['class' => 'float-right'],
                'headerOptions' => ['style' => 'max-width:5%; text-align: center;'],
                'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'],
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-eye"></i> Detail', '#', [
                            'class' => 'dropdown-item openModal',
                            'value' => Url::to(['view', 'id' => $model->id]),
                            'data-title' => 'Detail data OPD / Unit Kerja'
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-edit"></i> Ubah', '#', [
                            'class' => 'dropdown-item openModal',
                            'value' => Url::to(['update', 'id' => $model->id]),
                            'data-title' => 'Ubah data OPD / Unit Kerja'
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



