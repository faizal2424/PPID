<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\date\DatePicker;
use kartik\file\FileInput;
/** @var yii\web\View $this */
/** @var app\models\PermohonanInformasi $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="permohonan-informasi-form">

<?php $form = ActiveForm::begin(['id' => 'permohonan-informasi-form','options' => ['enctype' => 'multipart/form-data']]); ?>
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><?= Yii::t('app', 'Form Input Permohonan Informasi') ?></h3>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

                        <?php if (!Yii::$app->user->can('ppid-dinas')): ?>
                            <?= $form->field($model, 'opd_id')->widget(Select2::class, [
                                'data' => ArrayHelper::map(app\models\Opd::find()->orderBy('nama_opd')->all(), 'id', 'nama_opd'),
                                'options' => ['placeholder' => 'Pilih OPD...'],
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ]); ?>
                        <?php endif; ?>

                        <?= $form->field($model, 'kategori_permintaan')->dropDownList([
                            'Perorangan' => 'Perorangan',
                            'Lembaga / Organisasi' => 'Lembaga / Organisasi',
                            'Kelompok Orang' => 'Kelompok Orang',
                        ], [
                            'prompt' => '== Pilih Kategori Permohonan ==',
                            'id' => 'kategori-permintaan'
                        ]) ?>

                        <div id="field-nik">
                            <?= $form->field($model, 'nik')->textInput([
                            'maxlength' => true,
                            'pattern' => '\d+',
                            'title' => 'Hanya boleh angka',
                            'inputmode' => 'numeric'
                        ]) ?>
                        </div>

                        <div id="field-nama-lengkap">
                            <?= $form->field($model, 'nama_lengkap')->textInput(['maxlength' => true]) ?>
                        </div>

                        <div id="lembaga-fields" style="display: none;">
                            <?= $form->field($model, 'nama_lembaga')->textInput(['maxlength' => true]) ?>
                        </div>

                        <div id="kelompok-fields" style="display: none;">
                            <?= $form->field($model, 'nama_kelompok')->textInput(['maxlength' => true]) ?>
                        </div>


                        <?= $form->field($model, 'jenis_kelamin')->dropDownList([
                            'Laki-laki' => 'Laki-laki',
                            'Perempuan' => 'Perempuan'
                        ], ['prompt' => '== Pilih Jenis Kelamin']) ?>

                        <div id="field-ktp-pribadi">
                            <?= $form->field($model, 'ktp_pribadi')->widget(FileInput::class, [
                                'options' => ['accept' => '.pdf,image/*', 'id' => 'ktp-input'],
                                'pluginOptions' => [
                                    'allowedFileExtensions' => ['pdf', 'jpg', 'jpeg', 'png'],
                                    'maxFileSize' => 2048,
                                    'showUpload' => false,
                                    'showPreview' => true,
                                    'initialPreviewAsData' => true,
                                    'initialCaption' => $model->isNewRecord ? '' : 'File sudah ada (unggah baru untuk mengganti)',
                                    'initialPreview' => !$model->isNewRecord && $model->ktp_pribadi ? [
                                        \yii\helpers\Url::to(['preview-ktp', 'uuid' => $model->uuid])
                                    ] : [],
                                    'initialPreviewConfig' => !$model->isNewRecord && $model->ktp_pribadi ? [[
                                        'caption' => 'KTP Pengguna',
                                        'key' => $model->uuid,
                                        'downloadUrl' => \yii\helpers\Url::to(['preview-ktp', 'uuid' => $model->uuid]),
                                    ]] : [],
                                ],
                            ]) ?>
                        </div>

                        <?= $form->field($model, 'alamat')->textarea(['rows' => 2]) ?>

                        <?= $form->field($model, 'email')->textInput([
                            'maxlength' => true,
                            'pattern' => '[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$',
                            'title' => 'Masukkan email yang valid (contoh: user@example.com)'
                        ]) ?>

                        <?= $form->field($model, 'telepon')->textInput([
                            'maxlength' => true,
                            'pattern' => '\d+',
                            'title' => 'Hanya boleh angka',
                            'inputmode' => 'numeric'
                        ]) ?>

                        <?= $form->field($model, 'pekerjaan')->textInput(['maxlength' => true]) ?>
                    </div>

                    <div class="col-md-6">
                        <?= $form->field($model, 'tanggal_permohonan')->widget(DatePicker::class, [
                            'options' => ['placeholder' => 'Pilih tanggal permohonan...'],
                            'pluginOptions' => [
                                'autoclose' => true,
                                'format' => 'yyyy-mm-dd',
                                'todayHighlight' => true,
                            ]
                        ]) ?>

                        <div id="lembaga-fields-akta" style="display: none;">
                            <?= $form->field($model, 'akta_notaris')->widget(FileInput::class, [
                            'options' => ['accept' => '.pdf,image/*'],
                            'pluginOptions' => [
                                'allowedFileExtensions' => ['pdf', 'jpg', 'jpeg', 'png'],
                                'maxFileSize' => 2048,
                                'showUpload' => false,
                                'showPreview' => true,
                                'initialPreviewAsData' => true,
                                'initialCaption' => $model->isNewRecord ? '' : 'File sudah ada (unggah baru untuk mengganti)',
                                'initialPreview' => !$model->isNewRecord && $model->akta_notaris ? [
                                    \yii\helpers\Url::to(['preview-ktp', 'uuid' => $model->uuid])
                                ] : [],
                                'initialPreviewConfig' => !$model->isNewRecord && $model->akta_notaris ? [[
                                    'caption' => 'KTP Pengguna',
                                    'key' => $model->uuid,
                                    'downloadUrl' => \yii\helpers\Url::to(['preview-ktp', 'uuid' => $model->uuid]),
                                ]] : [],
                            ],
                        ]) ?>
                        </div>

                        <div id="kelompok-fields-surat-kuasa" style="display: none;">
                        <?= $form->field($model, 'surat_kuasa')->widget(FileInput::class, [
                            'options' => ['accept' => '.pdf,image/*'],
                            'pluginOptions' => [
                                'allowedFileExtensions' => ['pdf', 'jpg', 'jpeg', 'png'],
                                'maxFileSize' => 2048,
                                'showUpload' => false,
                                'showPreview' => true,
                                'initialPreviewAsData' => true,
                            ],
                        ]) ?>
                         </div>

                        <?= $form->field($model, 'rincian_informasi')->textarea(['rows' => 3]) ?>
                        <?= $form->field($model, 'tujuan_penggunaan')->textarea(['rows' => 3]) ?>

                        <?= $form->field($model, 'cara_memperoleh')->radioList([
                            'Melihat' => 'Melihat langsung',
                            'Membaca' => 'Membaca',
                            'Mendengarkan' => 'Mendengarkan',
                            'Mencatat' => 'Mencatat',
                        ], [
                            'item' => function($index, $label, $name, $checked, $value) {
                                $checkedAttr = $checked ? 'checked' : '';
                                return "<div class='form-check'>
                                            <label class='form-check-label'>
                                                <input type='radio' class='form-check-input' name='{$name}' value='{$value}' {$checkedAttr}> {$label}
                                            </label>
                                        </div>";
                            }
                        ]) ?>

                        <?= $form->field($model, 'salinan_informasi')->radioList([
                            'Softcopy' => 'Softcopy',
                            'Hardcopy' => 'Hardcopy',
                        ], [
                            'item' => function($index, $label, $name, $checked, $value) {
                                $checkedAttr = $checked ? 'checked' : '';
                                return "<div class='form-check'>
                                            <label class='form-check-label'>
                                                <input type='radio' class='form-check-input' name='{$name}' value='{$value}' {$checkedAttr}> {$label}
                                            </label>
                                        </div>";
                            }
                        ]) ?>

                        <?= $form->field($model, 'cara_mendapatkan')->radioList([
                            'Mengambil langsung' => 'Mengambil langsung',
                            'Email' => 'Mengirim via email',
                            'Kurir' => 'Kurir',
                            'Pos' => 'Pos',
                            'Faksimili' => 'Faksimili',
                        ], [
                            'item' => function($index, $label, $name, $checked, $value) {
                                $checkedAttr = $checked ? 'checked' : '';
                                return "<div class='form-check'>
                                            <label class='form-check-label'>
                                                <input type='radio' class='form-check-input' name='{$name}' value='{$value}' {$checkedAttr}> {$label}
                                            </label>
                                        </div>";
                            }
                        ]) ?>

                    </div>
                </div>
            <div class="card-footer">
                <div class="form-group">
                    <?= Html::submitButton('<i class="fas fa-save"></i> ' . Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
                    <?= Html::a('<i class="fas fa-arrow-left"></i> Kembali', ['index'], ['class' => 'btn btn-secondary float-right ml-2']) ?>
                </div>
            </div>
        </div>
   
    <?php ActiveForm::end(); ?>

</div>
<?php
$this->registerJs(<<<JS
function toggleKategoriForm() {
    var kategori = $('#kategori-permintaan').val();

    if (kategori === 'Lembaga / Organisasi') {
        $('#lembaga-fields').slideDown();
        $('#lembaga-fields-akta').slideDown();
        $('#kelompok-fields').slideUp();
        $('#kelompok-fields-surat-kuasa').slideUp();
        $('#field-nama-lengkap').slideUp();

        $("label[for='permohonaninformasi-nik']").text('NIK Pimpinan');
        $("#field-ktp-pribadi-wrapper label.control-label").text('KTP Pimpinan');

    } else if (kategori === 'Kelompok Orang') {
        $('#lembaga-fields').slideUp();
        $('#lembaga-fields-akta').slideUp();
        $('#kelompok-fields').slideDown();
        $('#kelompok-fields-surat-kuasa').slideDown();
        $('#field-nama-lengkap').slideUp();

        $("label[for='permohonaninformasi-nik']").text('NIK Perwakilan Kelompok');
        $("#field-ktp-pribadi-wrapper label.control-label").text('KTP Perwakilan');

    } else {
        $('#lembaga-fields').slideUp();
        $('#lembaga-fields-akta').slideUp();
        $('#kelompok-fields').slideUp();
        $('#kelompok-fields-surat-kuasa').slideUp();
        $('#field-nama-lengkap').slideDown();

        $("label[for='permohonaninformasi-nik']").text('NIK');
        $("#field-ktp-pribadi-wrapper label.control-label").text('KTP Pribadi');
    }
}

$(document).ready(toggleKategoriForm);
$('#kategori-permintaan').on('change', toggleKategoriForm);
JS);
?>

