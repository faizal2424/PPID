<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use kartik\file\FileInput;
use yii\helpers\Url;
use dosamigos\ckeditor\CKEditor;
/* @var $this yii\web\View */
/* @var $model app\models\InformasiPublik */
/* @var $detail app\models\InformasiPublikDetail */
/* @var $form yii\bootstrap4\ActiveForm */

$isChild = !empty($model->parent_id); 
?>

<div class="informasi-publik-form">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <div class="row">
        <!-- Kolom Informasi Utama -->
        <div class="col-md-6">
            <h5 class="mb-3">🗂️ Informasi Utama</h5>

            <?= $form->field($model, 'kategori_enum')->dropDownList([
                'Berkala' => 'Berkala',
                'Serta Merta' => 'Serta Merta',
                'Setiap Saat' => 'Setiap Saat',
                'Dikecualikan' => 'Dikecualikan',
            ], ['prompt' => '-- Pilih Kategori --']) ?>

             <?= $form->field($model, 'parent_id')->dropDownList(
                \app\models\InformasiPublik::getDropdownList($model->id ?? null),
                ['prompt' => '-- Tanpa Induk --']
            ) ?>

            <?= $form->field($model, 'judul')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'deskripsi')->widget(CKEditor::class, [
                'options' => ['rows' => 6],
                'preset' => 'standard', // bisa 'basic', 'standard', 'full'
            ]) ?>

            <?= $form->field($detail, 'url_eksternal')->textarea(['rows' => 2]) ?>


            <?= $form->field($model, 'is_aktif')->checkbox([
                'checked' => $model->isNewRecord ? true : (bool) $model->is_aktif,
            ]) ?>

        </div>

        <!-- Kolom Detail Informasi -->
        <div class="col-md-6" id="detail-section"
            style="<?= $isChild ? '' : 'display:none;' ?>">
            <h5 class="mb-3">📝 Detail Informasi</h5>

            <?= $form->field($detail, 'penanggung_jawab')->textInput() ?>
            <?= $form->field($detail, 'tahun_penerbitan')->textInput() ?>
            <?= $form->field($detail, 'bentuk_informasi')->textInput() ?>
            <?= $form->field($detail, 'jangka_waktu')->textInput() ?>
            <?= $form->field($detail, 'jenis_media')->textarea(['rows' => 2]) ?>
        </div>
    </div>

    <hr class="my-4">

    <!-- Bagian File -->
    <div class="row">
        <div class="col-12">
            <h5 class="mb-3">📎 Unggah File Pendukung</h5>

            <?= $form->field($detail, 'uploadedFiles[]')->widget(FileInput::class, [
                'options' => [
                    'multiple' => true,
                    'accept' => 'application/pdf'
                ],
                'pluginOptions' => [
                    'allowedFileExtensions' => ['pdf'],
                    'showPreview' => true,
                    'previewFileType' => 'pdf',
                    'initialPreviewAsData' => true,
                    // 'initialPreview' => $detail->getInitialPreviews(),
                    // 'initialPreviewConfig' => $detail->getInitialPreviewConfig(),
                    'overwriteInitial' => false,
                    'deleteUrl' => Url::to(['delete-file', 'id' => $model->id ?? 0]),
                ]
            ]) ?>
            <!--  -->
        </div>
    </div>

    <div class="form-group mt-4">
        <?= Html::submitButton('<i class="bi bi-save"></i> Simpan', ['class' => 'btn btn-success']) ?>
         <?= Html::a('<i class="bi bi-arrow-left"></i> Kembali', Url::previous('informasi-publik-index') ?: ['index'], [
            'class' => 'btn btn-secondary ml-2'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <?php if (!$model->isNewRecord && $model->files): ?>
        <div class="mt-5">
            <h6 class="mb-3">📂 File yang sudah diunggah:</h6>
            <ul class="list-group">
                <?php foreach ($model->files as $file): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="<?= Yii::getAlias('@web') . '/' . $file->file_path ?>" target="_blank">
                            <?= Html::encode($file->nama_file) ?>
                        </a>
                        <?= Html::a('🗑️', ['delete-file', 'id' => $file->id], [
                            'data' => ['confirm' => 'Yakin ingin menghapus file ini?', 'method' => 'post'],
                            'class' => 'btn btn-sm btn-outline-danger',
                            'title' => 'Hapus file',
                        ]) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

</div>


<?php
$parentId  = Html::getInputId($model, 'parent_id');   // ex: informasipublik-parent_id
$detailDiv = '#detail-section';

$js = <<<JS
function toggleDetail() {
    const hasParent = $('#$parentId').val() !== '';
    if (hasParent) {
        $('$detailDiv').slideDown();
    } else {
        $('$detailDiv').slideUp();
    }
}

// jalan pertama kali & setiap kali dropdown berubah
toggleDetail();
$('#$parentId').on('change', toggleDetail);
JS;

$this->registerJs($js);
?>