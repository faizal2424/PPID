<?php

use app\models\PermohonanInformasi;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use kartik\select2\Select2;
use kartik\daterange\DateRangePicker;
use yii\helpers\ArrayHelper;
use app\components\PpidHelper;
/** @var yii\web\View $this */
/** @var app\models\search\PermohonanInformasi $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Daftar Permohonan Informasi');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="permohonan-informasi-index">

    <?php Pjax::begin([
        'id' => 'permohonan-informasi-pjax',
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
            'before' => (PpidHelper::isPpidDinas() || PpidHelper::isPpidStaff()) 
                    ? Html::a('<i class="fas fa-plus"></i> Input Permohonan ', Url::to(['create']), [
                        'class' => 'btn btn-success',
                        'data-title' => 'Input ' . $this->title,
                    ])
                    : '',

            'after' => false,
        ],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'opd_id',
                'label' => 'OPD',
                'format' => 'raw',
                'value' => function ($model) {
                    // Decode JSON atau split jika disimpan sebagai string array
                    $opdIds = is_array($model->opd_id) ? $model->opd_id : json_decode($model->opd_id, true);
                    if (!$opdIds) return '(Tidak diketahui)';

                    $opds = \app\models\Opd::find()->where(['id' => $opdIds])->all();
                    return implode('<br>', array_map(fn($opd) =>
                        Html::tag('i', '', ['class' => 'fa fa-building text-muted me-1']) . Html::encode($opd->nama_opd),
                        $opds
                    ));
                },
                'filter' => Select2::widget([
                    'model' => $searchModel,
                    'attribute' => 'opd_id',
                    'data' => ArrayHelper::map(\app\models\Opd::find()->orderBy('nama_opd')->all(), 'id', 'nama_opd'),
                    'theme' => Select2::THEME_BOOTSTRAP,
                    'options' => [
                        'placeholder' => 'Semua OPD',
                        'multiple' => true,
                    ],
                    'pluginOptions' => ['allowClear' => true],
                ]),
                'visible' => !Yii::$app->user->can("ppid-dinas"),
            ],
      
            [
                'attribute' => 'kode_permohonan',
                'label' => 'Kode Permohonan',
                'format' => 'raw', // ini penting untuk render <br />
                'value' => function ($model) {
                    return '<strong>' . $model->kode_permohonan . '</strong><br /><small>' . $model->nomor_pendaftaran . '</small>';
                },
            ],
            
            [
                'attribute' => 'nama_lengkap',
                'format' => 'raw',
                'value' => function ($model) {
                    $nama = $model->nama_lengkap ?: ($model->nama_lembaga ?: $model->nama_kelompok);
                    return '<strong>' . htmlspecialchars($nama) . '</strong><br /><small>' . htmlspecialchars($model->nik) . '</small><br /><small>' . htmlspecialchars($model->kategori_permintaan) . '</small>';
                },
            ],

            
            [
                'attribute' => 'rincian_informasi',
                'format' => 'ntext',
                'contentOptions' => ['style' => 'max-width: 300px; white-space: normal;'],
            ],
            [
                'attribute' => 'tanggal_permohonan',
                'format' => ['date', 'php:d F Y'],
                'filter' => DateRangePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'tanggal_permohonan',
                    'convertFormat' => true,
                    'pluginOptions' => [
                        'locale' => ['format' => 'Y-m-d'],
                        'autoUpdateInput' => false,
                    ],
                    'presetDropdown' => true,
                ]),
            ],
            [
                'label' => 'Batas Waktu',
                'attribute' => 'batas_waktu',
                'value' => function ($model) {
                    return $model->getBatasWaktu();
                },
            ],
            [
                'label' => 'Kelengkapan Dokumen',
                'format' => 'raw',
                'value' => function ($model) {
                    $formulir = $model->checklist_formulir;
                    $ktp = $model->checklist_ktp;

                    // Cek jika dua-duanya lengkap
                    if ($formulir === 'Y' && $ktp === 'Y') {
                        return '<span class="badge bg-success">Lengkap</span>';
                    }

                    // Cek jika dua-duanya belum diperiksa (NULL atau kosong)
                    if (empty($formulir) && empty($ktp)) {
                        return '<span class="badge bg-secondary">Belum diperiksa</span>';
                    }

                    if ($formulir === 'N' && $ktp === 'N') {
                        return '<span class="badge bg-secondary">Perlu Diverifikasi</span>';
                    }

                    // Salah satu atau keduanya tidak lengkap
                    $status = [];
                    if ($formulir !== 'Y') {
                        $status[] = '<span class="badge bg-danger">Formulir tidak lengkap</span>';
                    }
                    if ($ktp !== 'Y') {
                        $status[] = '<span class="badge bg-danger">KTP tidak lengkap</span>';
                    }

                    return implode('<br>', $status);
                },
            ],

            [
                'attribute' => 'status_verifikasi',
                'format' => 'raw',
                'filter' => PermohonanInformasi::optsStatusVerifikasi(), // sesuaikan dengan nama model kamu
                'value' => function ($model) {
                    $status = $model->status_verifikasi;
                    switch ($status) {
                        case 'Menunggu':
                            return '<span class="badge badge-secondary">Menunggu</span>';
                        case 'Disetujui':
                            return '<span class="badge badge-success">Disetujui</span>';
                        case 'Ditolak':
                            return '<span class="badge badge-danger">Ditolak</span>';
                        case 'Diproses':
                            return '<span class="badge badge-warning">Dalam proses</span>';
                        default:
                            return $status;
                    }
                },
            ],
            [
                'attribute' => 'verified_at',
                'label' => 'Tanggal Selesai',
                'format' => ['date', 'php:d F Y'],
                'filter' => DateRangePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'verified_at',
                    'convertFormat' => true,
                    'pluginOptions' => [
                        'locale' => ['format' => 'Y-m-d'],
                        'autoUpdateInput' => false,
                    ],
                    'presetDropdown' => true,
                ]),
                'value' => function ($model) {
                    return $model->status_verifikasi === 'Disetujui' && $model->verified_at
                        ? Yii::$app->formatter->asDate($model->verified_at, 'php:d-m-Y')
                        : null;
                },
            ],

           [
                'label' => 'Nama PIC',
                'format' => 'raw',
                'value' => function ($model) {
                    $opdIds = is_array($model->opd_id) ? $model->opd_id : json_decode($model->opd_id, true);
                    if (!$opdIds || !is_array($opdIds)) {
                        return '<small class="text-muted">-</small>';
                    }

                    $opds = \app\models\Opd::find()->where(['id' => $opdIds])->all();
                    $list = [];

                    foreach ($opds as $opd) {
                        $pic = Html::encode($opd->pic->name ?? '(Tidak ada PIC)');
                        $list[] = "<small class='text-muted'>👤 $pic</small>";
                    }

                    return implode('<hr class="my-1">', $list);
                },
                'visible' => PpidHelper::isNotPpidDinas(),
            ],

            [
                'class' => ActionColumn::class,
                'dropdown' => true,
                'headerOptions' => ['style' => 'max-width:5%; text-align: center;'],
                'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'],
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        $hasJawaban = $model->jawabanOpd && count($model->jawabanOpd) > 0;

                        $route = $hasJawaban 
                            ? ['jawaban', 'uuid' => $model->uuid]
                            : ['view', 'uuid' => $model->uuid];

                        return Html::a('<i class="fas fa-eye me-1"></i> Detail Permohonan', Url::to($route), [
                            'class' => 'dropdown-item',
                            'data-title' => 'Detail data ' . $model->uuid,
                        ]);
                    },

                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-edit me-1"></i> Periksa Permohonan', Url::to(['update', 'uuid' => $model->uuid]), [
                            'class' => 'dropdown-item',
                            'data-title' => 'Ubah data ' . $model->uuid,
                        ]);
                    },

                    'delete' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-trash-alt me-1 text-danger"></i> Hapus', Url::to(['delete', 'uuid' => $model->uuid]), [
                            'class' => 'dropdown-item text-danger',
                            'data-confirm' => 'Yakin ingin menghapus item ini?',
                            'data-method' => 'post',
                            'data-title' => 'Hapus data ' . $model->uuid,
                        ]);
                    },
                ],
                'urlCreator' => function ($action, $model, $key, $index) {
                    return Url::to([$action, 'uuid' => $model->uuid]);
                },
                'dropdownButton' => [
                    'class' => 'btn btn-info btn-sm dropdown-toggle',
                    'label' => 'Actions',
                ],
            ],

        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
