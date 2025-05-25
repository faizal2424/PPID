<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\file\FileInput;
use kartik\date\DatePicker;

/** @var yii\web\View $this */
/** @var app\models\AgendaKegiatan $model */
/** @var yii\widgets\ActiveForm $form */

?>

<div class="card shadow border-0 mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><?= $model->isNewRecord ? 'Tambah Agenda Kegiatan' : 'Edit Agenda Kegiatan' ?></h5>
    </div>

    <div class="card-body">
        <?php $form = ActiveForm::begin([
            'options' => ['enctype' => 'multipart/form-data']
        ]); ?>

        <div class="row mb-3">
            <div class="col-md-8">
                <?= $form->field($model, 'judul')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Judul kegiatan, contoh: Workshop PPID'
                ])->label('Judul Kegiatan') ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'tanggal')->widget(DatePicker::class, [
                    'options' => ['placeholder' => 'Pilih tanggal kegiatan'],
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd'
                    ]
                ])->label('Tanggal Kegiatan') ?>
            </div>
        </div>

        <?= $form->field($model, 'deskripsi')->textarea([
            'rows' => 4,
            'placeholder' => 'Deskripsi kegiatan, lokasi, tujuan, narasumber, dll.'
        ])->label('Deskripsi Kegiatan') ?>

        <div class="card mt-4 border border-secondary-subtle">
            <div class="card-header bg-light">
                <strong>Upload Foto Kegiatan</strong>
                <div class="text-muted small">* Bisa pilih lebih dari satu gambar (multiple)</div>
            </div>
            <div class="card-body">
                <?= FileInput::widget([
                    'name' => 'fotoFiles[]',
                    'options' => ['multiple' => true, 'accept' => 'image/*'],
                    'pluginOptions' => [
                        'previewFileType' => 'image',
                        'browseLabel' => 'Pilih Foto',
                        'showUpload' => false,
                        'showCaption' => true,
                        'browseClass' => 'btn btn-outline-primary',
                        'removeClass' => 'btn btn-outline-danger',
                        'mainClass' => 'input-group-sm',
                        'initialPreviewAsData' => true,
                        'overwriteInitial' => false,
                    ]
                ]) ?>
            </div>
        </div>

        <div class="form-group mt-4">
            <?= Html::submitButton($model->isNewRecord ? 'Simpan Kegiatan' : 'Update Kegiatan', [
                'class' => 'btn btn-success me-2'
            ]) ?>
            <?= Html::a('Batal', ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
            <?php if (!$model->isNewRecord): ?>
            <div class="card border mt-4">
                <div class="card-header bg-light fw-bold">
                    Foto-foto Kegiatan
                </div>
                <div class="card-body">
                    <?php if (!empty($model->fotos)): ?>
                        <?= Html::beginForm(['hapus-foto-multiple'], 'post') ?>
                        <div class="row mb-3 align-items-center border-bottom pb-2">
                            <div class="col-md-1 text-center">
                                <?= Html::checkbox('check_all', false, [
                                    'label' => 'Pilih Semua',
                                    'class' => 'form-check-input me-2',
                                    'id' => 'check-all'
                                ]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= Html::submitButton('Hapus Foto Terpilih', [
                                'class' => 'btn btn-danger btn-sm ms-3',
                                'data-confirm' => 'Yakin ingin menghapus semua foto yang dipilih?',
                            ]) ?>
                            </div>
                        </div>

                        <?php foreach ($model->fotos as $i => $foto): ?>
                            <div class="row mb-3 align-items-center border-bottom pb-2">
                                <div class="col-md-1 text-center">
                                    <?= Html::checkbox('hapus[]', false, [
                                        'value' => $foto->id,
                                        'class' => 'form-check-input single-check'
                                    ]) ?>
                                </div>
                                <div class="col-md-3">
                                    <a href="<?= Yii::getAlias('@web') . '/' . $foto->file_path ?>" data-lightbox="galeri-kegiatan" data-title="<?= Html::encode($model->judul) ?>">
                                        <?= Html::img(Yii::getAlias('@web/' . $foto->file_path), [
                                            'class' => 'img-thumbnail',
                                            'style' => 'max-height: 120px;',
                                        ]) ?>
                                    </a>
                                </div>
                                <div class="col-md-5">
                                    <?= Html::hiddenInput("FotoUpdate[$i][id]", $foto->id) ?>
                                    <?= Html::label('Caption Foto', null, ['class' => 'form-label fw-semibold']) ?>
                                    <?= Html::textInput("FotoUpdate[$i][caption]", $foto->caption, [
                                        'class' => 'form-control',
                                        'placeholder' => 'Edit caption foto ini'
                                    ]) ?>
                                </div>
                                <!-- <div class="col-md-3 text-end">
                                    <?= Html::a('Hapus Foto', ['delete-foto', 'id' => $foto->id], [
                                        'class' => 'btn btn-outline-danger btn-sm',
                                        'data' => [
                                            'confirm' => 'Yakin ingin menghapus foto ini?',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
                                </div> -->
                            </div>
                        <?php endforeach; ?>

                        <?= Html::endForm() ?>
                    <?php else: ?>
                        <div class="alert alert-danger mt-4">
                            Belum ada foto yang diunggah untuk kegiatan ini.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php
            $this->registerJs("
                $('#check-all').on('change', function() {
                    $('.single-check').prop('checked', $(this).is(':checked'));
                });
            ");
            ?>
        <?php endif; ?>
    </div>
</div>
