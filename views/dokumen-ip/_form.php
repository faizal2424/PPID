<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use kartik\file\FileInput;
use yii\helpers\ArrayHelper;
use kartik\date\DatePicker;
use app\models\DokumenInformasiPublik; // pastikan namespace sesuai dengan struktur proyek Anda
use app\models\Opd; // pastikan namespace sesuai dengan struktur proyek Anda
use kartik\datetime\DateTimePicker;

/** @var yii\web\View $this */
/** @var app\models\DokumenInformasiPublik $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="dokumen-informasi-publik-form">
<?php $form = ActiveForm::begin(['id' => 'dip-opd-form','options' => ['enctype' => 'multipart/form-data']]); ?>
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><?= Yii::t('app', 'Form Input Dokumen Informasi Publik') ?></h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                    <?php if (!$model->isNewRecord): ?>
                        <!-- Tanggal Dibuat (hanya saat update) -->
                        <?= $form->field($model, 'tanggal_dibuat')->widget(DateTimePicker::class, [
                            'options' => ['placeholder' => 'Pilih tanggal & waktu'],
                            'pluginOptions' => [
                                'autoclose' => true,
                                'format' => 'yyyy-mm-dd hh:ii:ss',
                                'todayHighlight' => true,
                            ],
                        ]) ?>
                    <?php endif; ?>
                       <!-- Kategori Utama -->
                       <?= $form->field($model, 'kategori_id')->widget(Select2::class, [
                            'data' => ArrayHelper::map(
                                \app\models\KategoriInformasi::find()->where(['parent_id' => 0])->all(),
                                'id', 'nama'
                            ),
                            'options' => [
                                'placeholder' => 'Pilih Kategori Utama',
                            ],
                            'pluginOptions' => [
                                'allowClear' => true,
                                'dropdownParent' => new \yii\web\JsExpression('$("#modal")') // Ganti #modal-id dengan ID modal Anda
                            ],
                        ]) ?>

                        <?= $form->field($model, 'fk_opd')->widget(Select2::class, [
                                'data' => ArrayHelper::map(Opd::find()->all(), 'id', 'nama_opd'),
                                'options' => ['placeholder' => 'Pilih OPD...'],
                                'pluginOptions' => [
                                    'allowClear' => true,
                                    'dropdownParent' => new \yii\web\JsExpression('$("#modal")') // Ganti #modal-id dengan ID modal Anda
                                ],
                            ]) ?>

                        <?= $form->field($model, 'nama_dokumen')->textInput() ?>

                        <?= $form->field($model, 'keterangan_dokumen')->textarea(['rows' => 4]) ?>

                        <?php if ($model->file_core && $model->file_type === 'pdf'): ?>
                            <div class="mt-3">
                                <label><strong>Preview File:</strong></label><br>
                                <a href="<?= \yii\helpers\Url::to(['download', 'uuid' => $model->uuid]) ?>" target="_blank" data-pjax="0">
                                    <img src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6/svgs/solid/file-pdf.svg"
                                        alt="PDF Preview"
                                        style="width:80px; height:auto; border:1px solid #ccc; padding:5px; border-radius:4px;">
                                    <div><?= \yii\helpers\Html::encode($model->file_name) ?></div>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div> 
                    <div class="col-md-6">
                     <?= $form->field($model, 'tahun_dokumen')->widget(DatePicker::class, [
                            'type' => DatePicker::TYPE_COMPONENT_APPEND,
                            'options' => ['placeholder' => 'Pilih Tahun...'],
                            'pluginOptions' => [
                                'autoclose' => true,
                                'format' => 'yyyy',
                                'minViewMode' => 2, // hanya tampilkan tahun
                            ],
                        ]) ?>

                        <?= $form->field($model, 'tipe_dokumen')->dropDownList([
                            'file' => 'File',
                            'url' => 'Link',
                        ], ['prompt' => '== Pilih Tipe Dokumen ==']) ?>

                        <div id="file-upload-field" style="display:none">
                            <?= $form->field($model, 'file_name')->widget(FileInput::class, [
                                'options' => ['accept' => 'application/pdf'],
                                'pluginOptions' => [
                                    'showPreview' => true,
                                    'showCaption' => true,
                                    'showRemove' => true,
                                    'showUpload' => false, // upload dilakukan saat submit form
                                ]
                            ]) ?>
                        </div>

                        <div id="url-input-field" style="display:none">
                            <?= $form->field($model, 'link_url')->textInput(['placeholder' => 'Masukkan URL']) ?>
                        </div>

                    </div>  
                </div>
            </div>
            <div class="card-footer">
                <div class="form-group">
                    <?= Html::submitButton('<i class="fas fa-save"></i> ' . Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
                </div>
            </div>
        </div>
    <?php ActiveForm::end(); ?>

</div>

<?php
$js = <<<JS
function toggleDokumenField() {
    var tipe = $('#dokumeninformasipublik-tipe_dokumen').val();
    if (tipe === 'file') {
        $('#file-upload-field').show();
        $('#url-input-field').hide();
        $('#dokumeninformasipublik-link_url').val(''); // Kosongkan jika sebelumnya diisi
    } else if (tipe === 'url') {
        $('#url-input-field').show();
        $('#file-upload-field').hide();
        $('#dokumeninformasipublik-file_name').val(''); // Kosongkan input file
    } else {
        $('#file-upload-field, #url-input-field').hide();
    }
}

$('#dokumeninformasipublik-tipe_dokumen').on('change', toggleDokumenField);
toggleDokumenField(); // panggil saat load awal
JS;

$this->registerJs($js);
?>