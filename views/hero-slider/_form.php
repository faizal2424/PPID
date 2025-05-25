<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\file\FileInput;
use yii\helpers\Url;
/** @var yii\web\View $this */
/** @var app\models\HeroSlider $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="hero-slider-form card shadow-sm mb-4">
    <div class="card-header bg-primary text-white fw-bold">
        <?= $model->isNewRecord ? 'Tambah Slider Baru' : 'Edit Slider: ' . Html::encode($model->judul) ?>
    </div>
    <div class="card-body">

            <?php $form = ActiveForm::begin([
                'options' => ['enctype' => 'multipart/form-data'],
            ]); ?>

            <div class="row mb-3">
                <div class="col-md-4">
                    <?= $form->field($model, 'judul')->textInput([
                        'class' => 'form-control',
                        'placeholder' => 'Judul slider, misal: SIAPP NDAN',
                    ])->label('Judul Slider') ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'status')->dropDownList([
                        'aktif' => 'Aktif',
                        'arsip' => 'Arsip',
                    ], [
                        'class' => 'form-select',
                        'prompt' => 'Pilih Status Slider',
                    ])->label('Status') ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'sort_order')->input('number', [
                        'class' => 'form-control',
                        'placeholder' => 'Urutan tampil slider',
                    ])->label('Urutan Tampil') ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                   <?= $form->field($model, 'imageFile')->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*'],
                    'pluginOptions' => [
                        'initialPreview' => !$model->isNewRecord && $model->image_path ? [
                            Url::to('@web/' . $model->image_path, true),
                        ] : [],
                        'initialPreviewAsData' => true,
                        'initialPreviewFileType' => 'image',
                        'overwriteInitial' => true,
                        'showRemove' => true,
                        'showUpload' => false,
                        'maxFileSize' => 2048,
                    ],
                ])->label('Upload Gambar (Ukuran tepat 1904x405 piksel, Max 2MB)') ?>
                </div>
            </div>
    </div>

        <div class="card-footer bg-light border-top">
            <div class="d-flex justify-content-between">
                 <?= Html::submitButton('<i class="bi bi-save me-1"></i> Simpan', [
                    'class' => 'btn btn-success',
                ]) ?>
                <?= Html::a('<i class="bi bi-arrow-left-circle me-1"></i> Kembali', ['index'], [
                    'class' => 'btn btn-secondary',
                ]) ?>
                
               
            </div>
        </div>


        <?php ActiveForm::end(); ?>
</div>
