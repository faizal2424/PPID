<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\file\FileInput;
use kartik\date\DatePicker;

/** @var yii\web\View $this */
/** @var app\models\LaporanPpid $model */
/** @var yii\widgets\ActiveForm $form */
?>

    <div class="card card-primary">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Form Laporan / Survey PPID</h5>
        </div>

        <div class="card-body">
            <?php $form = ActiveForm::begin([
                'options' => ['enctype' => 'multipart/form-data']
            ]); ?>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'category')->dropDownList([
                        'laporan' => 'Laporan',
                        'survey' => 'Survei',
                    ], ['prompt' => 'Pilih Kategori']) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'year')->widget(DatePicker::class, [
                        'type' => DatePicker::TYPE_INPUT,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy',
                            'minViewMode' => 2,
                        ]
                    ]) ?>
                </div>
            </div>

            <?= $form->field($model, 'title')->textInput(['maxlength' => true,'placeholder' => 'Contoh : Laporan PPID Tahun 2025']) ?>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'pdf_file')->widget(\kartik\file\FileInput::class, [
                        'options' => ['accept' => '.pdf'],
                        'pluginOptions' => [
                            'showPreview' => true,
                            'previewFileType' => 'pdf',
                            'showUpload' => false,
                            'initialPreviewAsData' => true,
                            'overwriteInitial' => true,
                            'initialPreview' => $model->isNewRecord || !$model->file_path 
                                ? [] 
                                : [Yii::getAlias('@web') . '/' . $model->file_path],
                            'initialPreviewConfig' => $model->isNewRecord || !$model->file_path 
                                ? [] 
                                : [[
                                    'type' => 'pdf',
                                    'caption' => basename($model->file_path),
                                    'url' => Yii::getAlias('@web') . '/' . $model->file_path,
                                ]],
                            'browseLabel' => 'Pilih File PDF',
                        ]
                    ]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'image_file')->widget(\kartik\file\FileInput::class, [
                        'options' => ['accept' => 'image/*'],
                        'pluginOptions' => [
                            'showPreview' => true,
                            'showUpload' => false,
                            'initialPreviewAsData' => true,
                            'overwriteInitial' => true,
                            'initialPreview' => $model->isNewRecord || !$model->cover_image 
                                ? [] 
                                : [Yii::getAlias('@web') . '/' . $model->cover_image],
                            'initialPreviewConfig' => $model->isNewRecord || !$model->cover_image 
                                ? [] 
                                : [['caption' => basename($model->cover_image)]],
                            'browseLabel' => 'Pilih Gambar Sampul',
                        ]
                    ]) ?>
                </div>

            </div>

            <div class="row">
                <div class="col-md-6">
                     <?= $form->field($model, 'highlight')->checkbox(['label' => 'Tandai sebagai Highlight']) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ], ['prompt' => 'Pilih Status']) ?>
                </div>
            </div>

            <div class="form-group mt-3">
                <?= Html::submitButton('<i class="bi bi-save"></i> Simpan', ['class' => 'btn btn-success']) ?>
                <?= Html::a('Kembali', ['index'], ['class' => 'btn btn-secondary ms-2']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
