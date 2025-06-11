<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\date\DatePicker;
use kartik\file\FileInput;
use app\components\PpidHelper;
/** @var yii\web\View $this */
/** @var app\models\PermohonanInformasi $model */
/** @var yii\widgets\ActiveForm $form */
$isJawabanSet = !empty($model->jawaban);
$isLengkap = ($model->checklist_formulir === 'Y') && ($model->checklist_ktp === 'Y');

$isNotPpidDinas = !Yii::$app->user->can('ppid-dinas');
$isPpidDinas = Yii::$app->user->can('ppid-dinas');
?>

<div class="permohonan-informasi-form">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title"><?= Yii::t('app', 'Form Input Permohonan Informasi') ?></h3>
        </div>
            <?php $form = ActiveForm::begin(['id' => 'permohonan-informasi-form','options' => ['enctype' => 'multipart/form-data']]); ?>
            
            <div class="card-body">
                <div class="row">
                    <div class="<?= $model->isNewRecord ? 'col-md-6' : 'col-md-4' ?>">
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


                        <div id="field-jenis-kelamin">
                            <?= $form->field($model, 'jenis_kelamin')->dropDownList([
                                'Laki-laki' => 'Laki-laki',
                                'Perempuan' => 'Perempuan'
                            ], ['prompt' => '== Pilih Jenis Kelamin']) ?>
                        </div>


                        <div id="field-ktp-pribadi">
                            <?= $form->field($model, 'ktp_pribadi')->widget(FileInput::class, [
                                'options' => ['accept' => '.pdf,image/*'],
                                'pluginOptions' => [
                                    'allowedFileExtensions' => ['pdf', 'jpg', 'jpeg', 'png'],
                                    'maxFileSize' => 2048,
                                    'showUpload' => false,
                                    'showPreview' => true,
                                    'initialPreviewAsData' => true, // HARUS TRUE karena preview berasal dari URL yang berisi data file
                                    'initialPreview' => !$model->isNewRecord && $model->ktp_pribadi ? [
                                        Url::to(['preview-ktp', 'uuid' => $model->uuid])
                                    ] : [],
                                    'initialPreviewConfig' => !$model->isNewRecord && $model->ktp_pribadi ? [[
                                        'caption' => 'KTP Pengguna',
                                        'key' => $model->uuid,
                                        'type' => $model->getKtpMimeTypeForPreview(), // kita buat method ini
                                        'downloadUrl' => Url::to(['preview-ktp', 'uuid' => $model->uuid]),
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

                    <div class="<?= $model->isNewRecord ? 'col-md-6' : 'col-md-4' ?>">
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
                       <?php if (PpidHelper::isPpidUtama()): ?>
                        <?= $form->field($model, 'status_verifikasi')->dropDownList(
                            \app\models\PermohonanInformasi::optsStatusVerifikasi(), // memanggil static method ops() dari model
                            ['prompt' => '- Pilih Status Verifikasi -']
                        ) ?>
                    <?php endif; ?>

                    </div>
                    
                    <div class="col-md-4">
                        <?php if ((!$model->isNewRecord) && (PpidHelper::isPpidDinas() OR PpidHelper::isPpidStaff())){ ?>
                        <h5><b>Checklist Kelengkapan Dokumen</b></h5>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th><?= Html::encode($model->kategori_permintaan) ?></th>
                                    <th class="text-center">Sesuai</th>
                                    <th class="text-center">Tidak Sesuai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Formulir Permohonan</td>
                                    <td class="text-center">
                                        <?= Html::radio('checklist_formulir', $model->checklist_formulir === 'Y', [
                                            'value' => 'Y', 'class' => 'checklist-radio', 'data-item' => 'formulir',
                                        ]) ?>
                                    </td>
                                    <td class="text-center">
                                        <?= Html::radio('checklist_formulir', $model->checklist_formulir === 'N', [
                                            'value' => 'N', 'class' => 'checklist-radio', 'data-item' => 'formulir',
                                        ]) ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Fotokopi KTP / Identitas Pribadi</td>
                                    <td class="text-center">
                                        <?= Html::radio('checklist_ktp', $model->checklist_ktp === 'Y', [
                                            'value' => 'Y', 'class' => 'checklist-radio', 'data-item' => 'ktp',
                                        ]) ?>
                                    </td>
                                    <td class="text-center">
                                        <?= Html::radio('checklist_ktp', $model->checklist_ktp === 'N', [
                                            'value' => 'N', 'class' => 'checklist-radio', 'data-item' => 'ktp',
                                        ]) ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="form-group">
                            <?= Html::textarea('catatan_pemohon',   $model->catatan_pemohon, [
                                'class' => 'form-control', 'rows' => 4, 'id' => 'btn-catatan', 'placeholder' => 'Masukan Catatan Untuk Pemohon'
                            ]) ?>
                        </div>

                        <div class="form-group">
                            <?= Html::submitButton('Ajukan Perbaikan Ke Pemohon', [
                                'class' => 'btn btn-primary', 'id' => 'btn-ajukan', 'name' => 'perbaikan-dokumen','value' => 1,'style' => 'display:none'
                            ]) ?>
                          <?php

                            if ($isLengkap){ ?>
                                <!-- Blok sukses: kamu bisa tampilkan alert atau icon sukses -->
                                 <div id="btn-lanjut">
                                    <div class="alert alert-success " >
                                        <i class="fas fa-check-circle"></i> Dokumen lengkap
                                    </div>
                                    <?= $form->field($model, 'kode_permohonan')->textInput(['maxlength' => true, 'disabled' => true]) ?>
                                    <?= $form->field($model, 'batas_waktu')->textInput([
                                            'readonly' => true,
                                            'value' => $model->getBatasWaktu(),
                                        ]) ?>
                                    <p><b>Jawab Langsung</b></p>
                                    <?= Html::a('<i class="fas fa-hand-point-right"></i> Lanjutkan jawaban permohonan', 
                                    ['jawaban', 'uuid' => $model->uuid], 
                                    ['class' => 'btn btn-primary btn-block']) ?>
                                 </div>
                            <?php } else { ?>

                            <?= Html::submitButton('<i class="fas fa-check"></i> Dokumen Lengkap', [
                                'class' => 'btn btn-success',
                                'id' => 'btn-lanjut',
                                'name' => 'dokumen-lengkap',
                                'value' => 1,
                                'style' => $isLengkap ? 'display:none' : '',
                            ]) ?>
                            <?php } ?>
                        </div>
                    </div>

                    <?php
                    $this->registerJs("
                        function updateChecklistButtons() {
                            let formulir = $('input[name=\"checklist_formulir\"]:checked').val();
                            let ktp = $('input[name=\"checklist_ktp\"]:checked').val();

                            if (formulir === 'Y' && ktp === 'Y') {
                                $('#btn-lanjut').show();
                                $('#btn-ajukan').hide();
                                $('#btn-catatan').hide();
                            } else {
                                $('#btn-lanjut').hide();
                                $('#btn-ajukan').show();
                                $('#btn-catatan').show();
                            }
                        }

                        $('.checklist-radio').on('change', updateChecklistButtons);
                        updateChecklistButtons();
                    ");
                    ?>
                <?php } else {   ?>
                    <?php if($model->status_verifikasi === 'Disetujui') { ?>
                        <div class="alert alert-secondary d-flex align-items-center" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <div>Permohonan Informasi Sudah selesai !</div>
                            </div>
                        <?php } else { ?>
                            <?php if ($isLengkap){ ?>
                            <div class="alert alert-success " >
                                <i class="fas fa-check-circle"></i> Dokumen lengkap
                            </div> 
                            <?php } ?>
                    <?php } ?>
                    <!-- jika jawaban sudah ada -->
                        <?php if(!empty($model->jawaban) ) { ?>
                                <?= Html::a('<i class="fas fa-hand-point-right"></i> Lihat jawaban permohonan', 
                                ['jawaban', 'uuid' => $model->uuid], 
                                ['class' => 'btn btn-primary btn-block']) ?>
                                
                        <?php } else { ?>
                        <div class="alert alert-warning d-flex align-items-center" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <div>PIC PPID Dinas belum memberikan jawaban!</div>
                        </div>

                        <?php } ?>
                <?php } ?>

                </div>
            </div>

            <div class="card-footer">
                <div class="form-group">
                    <?= Html::submitButton('<i class="fas fa-save"></i> ' . Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
                    <?= Html::a('<i class="fas fa-arrow-left"></i> Kembali', ['index'], ['class' => 'btn btn-secondary float-right ml-2']) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
    </div>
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
        $('#field-jenis-kelamin').slideUp(); // hide

        $("label[for='permohonaninformasi-nik']").text('NIK Pimpinan');
        $("#field-ktp-pribadi-wrapper label.control-label").text('KTP Pimpinan');

    } else if (kategori === 'Kelompok Orang') {
        $('#lembaga-fields').slideUp();
        $('#lembaga-fields-akta').slideUp();
        $('#kelompok-fields').slideDown();
        $('#kelompok-fields-surat-kuasa').slideDown();
        $('#field-nama-lengkap').slideUp();
        $('#field-jenis-kelamin').slideUp(); // hide

        $("label[for='permohonaninformasi-nik']").text('NIK Perwakilan Kelompok');
        $("#field-ktp-pribadi-wrapper label.control-label").text('KTP Perwakilan');

    } else {
        $('#lembaga-fields').slideUp();
        $('#lembaga-fields-akta').slideUp();
        $('#kelompok-fields').slideUp();
        $('#kelompok-fields-surat-kuasa').slideUp();
        $('#field-nama-lengkap').slideDown();
        $('#field-jenis-kelamin').slideDown(); // show

        $("label[for='permohonaninformasi-nik']").text('NIK');
        $("#field-ktp-pribadi-wrapper label.control-label").text('KTP Pribadi');
    }
}

$(document).ready(toggleKategoriForm);
$('#kategori-permintaan').on('change', toggleKategoriForm);
JS);
?>


