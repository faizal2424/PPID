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
use app\models\JawabanPermohonan;
use app\models\Opd;
/** @var yii\web\View $this */
/** @var app\models\PermohonanInformasi $model */
/** @var yii\widgets\ActiveForm $form */



$isJawabanSet = !empty($model->jawaban);
$isLengkap = $model->isDokumenLengkap();

$isDisabled = (PpidHelper::isPpidDinas() || PpidHelper::isPpidUtama()) &&
    !Yii::$app->user->can('updateOwnPermohonan', ['model' => $model] ) && !$model->isNewRecord;

?>

<div class="permohonan-informasi-form">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title"><?= Yii::t('app', 'Form Input Permohonan Informasi') ?></h3>
        </div>
            <?php $form = ActiveForm::begin(['id' => 'permohonan-informasi-form','options' => ['enctype' => 'multipart/form-data']]); ?>
            <!-- show summary error here -->
             <?= $form->errorSummary($model, ['class' => 'alert alert-danger']) ?>
            <div class="card-body">
                <div class="row">
                    
                    <div class="<?= $model->isNewRecord ? 'col-md-6' : 'col-md-4' ?>">
                            <?php if (!Yii::$app->user->can('ppid-dinas')): ?>
                            <?= $form->field($model, 'opd_id')->widget(Select2::class, [
                                'data' => ArrayHelper::map(app\models\Opd::find()->orderBy('nama_opd')->all(), 'id', 'nama_opd'),
                                'theme' => Select2::THEME_BOOTSTRAP,
                                'options' => [
                                    'placeholder' => 'OPD',
                                    'multiple' => true,
                                    'autocomplete' => 'off',
                                    'disabled' => $isDisabled, // ini efektif untuk Select2
                                ],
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
                            'id' => 'kategori-permintaan',
                            'readonly' => $isDisabled
                        ]) ?>

                        <div id="field-nik">
                           <?= $form->field($model, 'nik')->textInput([
                                'maxlength' => 16,
                                'pattern' => '\d{16}', // untuk HTML5 validation
                                'title' => 'NIK harus terdiri dari 16 digit angka',
                                'inputmode' => 'numeric', // tampilan numeric keyboard di mobile
                                'placeholder' => 'Contoh: 3312345678901234',
                                'readonly' => $isDisabled,
                                'class' => 'form-control only-numeric'
                            ]) ?>
                            <small class="form-text text-muted">Masukkan NIK dengan tepat, terdiri dari 16 digit angka.</small>

                        </div>

                        <div id="field-nama-lengkap">
                            <?= $form->field($model, 'nama_lengkap')->textInput(['maxlength' => true, 'readonly' => $isDisabled]) ?>
                        </div>

                        <div id="lembaga-fields" style="display: none;">
                            <?= $form->field($model, 'nama_lembaga')->textInput(['maxlength' => true, 'readonly' => $isDisabled]) ?>
                        </div>

                        <div id="kelompok-fields" style="display: none;">
                            <?= $form->field($model, 'nama_kelompok')->textInput(['maxlength' => true, 'readonly' => $isDisabled]) ?>
                        </div>

                        <div id="field-jenis-kelamin">
                            <?= $form->field($model, 'jenis_kelamin')->dropDownList([
                                'Laki-laki' => 'Laki-laki',
                                'Perempuan' => 'Perempuan'
                            ], ['prompt' => '== Pilih Jenis Kelamin', 'readonly' => $isDisabled]) ?>
                        </div>


                        <div id="field-ktp-pribadi">
                            <?= PpidHelper::renderFileInput($form, $model, 'ktp_pribadi', 'KTP Pemohon', $isDisabled) ?>
                        </div>

                        <?= $form->field($model, 'alamat')->textarea(['rows' => 2,'readonly' => $isDisabled]) ?>

                        <?= $form->field($model, 'email')->textInput([
                            'maxlength' => true,
                            'pattern' => '[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$',
                            'title' => 'Masukkan email yang valid (contoh: user@example.com)',
                            'readonly' => $isDisabled
                        ]) ?>

                       <?= $form->field($model, 'telepon')->textInput([
                            'maxlength' => 12,
                            'pattern' => '^08\d{9,10}$', // harus diawali 08 dan total 10–12 digit
                            'title' => 'Nomor telepon harus terdiri dari 10–12 digit dan diawali 08',
                            'inputmode' => 'numeric',
                            'placeholder' => 'Contoh: 081234567890',
                            'readonly' => $isDisabled,
                            'class' => 'form-control only-telepon'
                        ]) ?>

                        <?= $form->field($model, 'pekerjaan')->textInput(['maxlength' => true,'readonly' => $isDisabled]) ?>
                    </div>

                    <div class="<?= $model->isNewRecord ? 'col-md-6' : 'col-md-4' ?>">
                        <?= $form->field($model, 'tanggal_permohonan')->widget(DatePicker::class, [
                            'options' => [
                                'placeholder' => 'Pilih tanggal permohonan...',
                                'readonly' => $isDisabled,
                            ],
                            'pluginOptions' => [
                                'autoclose' => true,
                                'format' => 'yyyy-mm-dd',
                                'todayHighlight' => true,
                                'endDate' => date('Y-m-d'), // ← Batasi maksimal ke hari ini
                            ]
                        ]) ?>
          

                        <div id="lembaga-fields-akta" style="display: none;">
                            <?= PpidHelper::renderFileInput($form, $model, 'akta_notaris', 'Akta Notaris', $isDisabled) ?>
                        </div>

                        <div id="kelompok-fields-surat-kuasa" style="display: none;">
                            <?= PpidHelper::renderFileInput($form, $model, 'surat_kuasa', 'Surat Kuasa', $isDisabled) ?>
                        </div>

                        <?= $form->field($model, 'rincian_informasi')->textarea(['rows' => 3,'readonly' => $isDisabled]) ?>
                        <?= $form->field($model, 'tujuan_penggunaan')->textarea(['rows' => 3,'readonly' => $isDisabled]) ?>

                       <?= $form->field($model, 'cara_memperoleh')->radioList([
                            'Melihat' => 'Melihat langsung',
                            'Membaca' => 'Membaca',
                            'Mendengarkan' => 'Mendengarkan',
                            'Mencatat' => 'Mencatat',
                        ], [
                            'item' => function($index, $label, $name, $checked, $value) use ($isDisabled) {
                                $checkedAttr = $checked ? 'checked' : '';
                                $disabledAttr = $isDisabled ? 'disabled' : '';
                                return "<div class='form-check'>
                                            <label class='form-check-label'>
                                                <input type='radio' class='form-check-input' name='{$name}' value='{$value}' {$checkedAttr} {$disabledAttr}> {$label}
                                            </label>
                                        </div>";
                            }
                        ]) ?>

                        <?= $form->field($model, 'salinan_informasi')->radioList([
                            'Softcopy' => 'Softcopy',
                            'Hardcopy' => 'Hardcopy',
                        ], [
                            'item' => function($index, $label, $name, $checked, $value) use ($isDisabled) {
                                $checkedAttr = $checked ? 'checked' : '';
                                $disabledAttr = $isDisabled ? 'disabled' : '';
                                return "<div class='form-check'>
                                            <label class='form-check-label'>
                                                <input type='radio' class='form-check-input' name='{$name}' value='{$value}' {$checkedAttr} {$disabledAttr}> {$label}
                                            </label>
                                        </div>";
                            }
                        ]) ?>

                        <?= $form->field($model, 'cara_mendapatkan')->radioList([
                            'Mengambil Langsung' => 'Mengambil langsung',
                            'Email' => 'Mengirim via email',
                            'Kurir' => 'Kurir',
                            'Pos' => 'Pos',
                            'Faksimili' => 'Faksimili',
                        ], [
                            'item' => function($index, $label, $name, $checked, $value) use ($isDisabled) {
                                $checkedAttr = $checked ? 'checked' : '';
                                $disabledAttr = $isDisabled ? 'disabled' : '';
                                return "<div class='form-check'>
                                            <label class='form-check-label'>
                                                <input type='radio' class='form-check-input' name='{$name}' value='{$value}' {$checkedAttr} {$disabledAttr}> {$label}
                                            </label>
                                        </div>";
                            }
                        ]) ?>


                        <?php if (PpidHelper::isPpidUtama()): ?>
                        <?= $form->field($model, 'status_verifikasi')->dropDownList(
                            \app\models\PermohonanInformasi::optsStatusVerifikasi(), // memanggil static method ops() dari model
                            ['prompt' => '- Pilih Status Verifikasi -']
                        ) ?>

                        <div id="alasan-penolakan-wrapper" style="display: none;">
                            <?= $form->field($model, 'alasan_penolakan')->textarea([
                                'rows' => 3,
                                'placeholder' => 'Tuliskan alasan penolakan...',
                            ]) ?>
                        </div>
                        <?php endif; ?>

                    </div>
                   <?php if (!$model->isNewRecord): ?>
                    <div class="col-md-4">

                        <!-- Checklist Dokumen: PPID Dinas -->
                        <?php if (PpidHelper::isPpidDinas() && !$isLengkap): ?>
                            <h5><b>Checklist Kelengkapan Dokumen</b></h5>
                            <div class="alert alert-warning">🔎 Dalam proses verifikasi oleh PPID Staff</div>
                        <?php endif; ?>

                       

                        <!-- Checklist Dokumen: PPID Staff -->
                        <?php if (PpidHelper::isPpidStaff()): ?>
                            <h5><b>Checklist Kelengkapan Dokumen</b></h5>
                            <div id="checklist-staff">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th><?= Html::encode($model->kategori_permintaan) ?></th>
                                            <th class="text-center">Sesuai</th>
                                            <th class="text-center">Tidak Sesuai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ([
                                            'checklist_formulir' => 'Formulir Permohonan',
                                            'checklist_ktp' => 'Fotokopi KTP',
                                        ] as $attr => $label): ?>
                                            <tr>
                                                <td><?= $label ?></td>
                                                <td class="text-center"><?= Html::radio($attr, $model->$attr === 'Y', ['value' => 'Y', 'class' => 'checklist-radio']) ?></td>
                                                <td class="text-center"><?= Html::radio($attr, $model->$attr === 'N', ['value' => 'N', 'class' => 'checklist-radio']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?= Html::textarea('catatan_pemohon', $model->catatan_pemohon, [
                                    'class' => 'form-control', 'rows' => 4, 'id' => 'btn-catatan', 'placeholder' => 'Masukan catatan untuk pemohon']) ?>
                                <?= Html::submitButton('Ajukan Perbaikan ke Pemohon', [
                                    'class' => 'btn btn-primary mt-2', 'id' => 'btn-ajukan', 'name' => 'perbaikan-dokumen', 'value' => 1, 'style' => 'display:none']) ?>
                            </div>
                        <?php endif; ?>

                        <!-- Aksi jika lengkap -->
                        <?php if ($isLengkap): ?>
                            <div id="btn-lanjut" class="mt-3">
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle"></i> Dokumen lengkap
                                </div>
                                <?= $form->field($model, 'kode_permohonan')->textInput(['readonly' => true]) ?>
                                <?= $form->field($model, 'batas_waktu')->textInput(['readonly' => true, 'value' => $model->getBatasWaktu()]) ?>

                                <?php if (PpidHelper::isPpidDinas()): ?>
                                    <p><b>Jawab Langsung</b></p>
                                    <?= Html::a('<i class="fas fa-hand-point-right"></i> Lanjutkan jawaban permohonan',
                                        ['jawaban', 'uuid' => $model->uuid], ['class' => 'btn btn-primary btn-block']) ?>
                                <?php endif; ?>
                            </div>
                        <?php elseif (PpidHelper::isPpidStaff()): ?>
                            <?= Html::submitButton('<i class="fas fa-check"></i> Dokumen Lengkap', [
                                'class' => 'btn btn-success', 'id' => 'btn-lanjut', 'name' => 'dokumen-lengkap', 'value' => 1]) ?>
                        <?php endif; ?>

                         <!-- Checklist Dokumen: PPID Utama -->
                        <?php if (PpidHelper::isPpidUtama()): ?>
                            <?php if (!$isLengkap): ?>
                                <h5><b>Checklist Kelengkapan Dokumen</b></h5>
                                <div class="alert alert-warning">🔎 Dalam proses verifikasi oleh PPID Staff</div>
                            <?php else:
                                $jawabanOpd = JawabanPermohonan::find()->where(['permohonan_id' => $model->id])->all();
                                $jumlahJawaban = count($jawabanOpd);
                                $jumlahDisetujui = count(array_filter($jawabanOpd, fn($j) => $j->status === 'Disetujui'));
                            ?>
                                <?php if ($jumlahJawaban > 0 && $jumlahJawaban === $jumlahDisetujui): ?>
                                    <div class="alert alert-warning">
                                        ✅ Semua jawaban dari OPD telah <i>Disetujui</i>. Silakan finalisasi dan kirim ke pemohon.
                                    </div>
                                <?php elseif ($jumlahJawaban > 0): ?>
                                    <div class="alert alert-info">
                                        📨 Jawaban OPD sebagian tersedia. Menunggu validasi atau perbaikan.
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- Pilih jawaban OPD -->
                        <?php if (PpidHelper::isPpidStaff() && $isLengkap): ?>
                            <hr>
                            <p><b>Pilih Jawaban OPD yang Disetujui</b></p>
                            <?php
                            $opdIds = is_array($model->opd_id) ? $model->opd_id : json_decode($model->opd_id, true);
                            $jawabanOpd = JawabanPermohonan::find()
                                ->where(['permohonan_id' => $model->id])
                                ->indexBy('opd_id')->all();
                            $opds = Opd::find()->where(['id' => $opdIds])->all();
                            ?>
                            <?php foreach ($opds as $opd):
                                $jawaban = $jawabanOpd[$opd->id] ?? null;
                                $sudah = $jawaban !== null;
                                $checked = $jawaban && $jawaban->is_selected_by_ppid_staff;
                                $status = $jawaban->status ?? null;
                                $cardClass = match (true) {
                                    $checked => 'alert-light border-success',
                                    $status === 'Revisi' => 'bg-warning-subtle border-warning',
                                    default => 'bg-light border-danger'
                                };
                            ?>
                            <div class="alert <?= $cardClass ?> border p-2 mb-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        🏢 <strong><?= Html::encode($opd->nama_opd) ?></strong>
                                        <?= $sudah
                                            ? '<span class="badge badge-success">Sudah menjawab</span>'
                                            : '<span class="badge badge-warning">Belum menjawab</span>' ?>
                                        <br><small class="text-muted">👤 <?= Html::encode($opd->pic->name ?? '(Tidak ada PIC)') ?></small>
                                        <?php if ($sudah): ?>
                                            <br><?= Html::tag('span', $status === 'Disetujui' ? 'Disetujui' : ($status === 'Revisi' ? 'Revisi' : 'Belum divalidasi'), [
                                                'class' => 'badge ' . ($status === 'Disetujui' ? 'badge-success' : ($status === 'Revisi' ? 'badge-warning' : 'badge-secondary'))
                                            ]) ?>
                                            <?= $jawaban->updated_at
                                                ? '<small class="text-muted"><i class="fas fa-clock"></i> ' . date('d-m-Y H:i', strtotime($jawaban->updated_at)) . '</small>'
                                                : '' ?>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($sudah): ?>
                                        <div>
                                            <?= Html::a('<i class="fas fa-eye"></i> Lihat Jawaban', ['jawaban', 'uuid' => $model->uuid, 'opd' => $opd->id], ['class' => 'btn btn-sm btn-info mr-2']) ?>
                                            <?= $status === 'Disetujui'
                                                ? Html::checkbox("selected_opd_ids[]", $checked, ['value' => $opd->id])
                                                : '<span class="text-muted"><i class="fas fa-ban"></i></span>' ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?= Html::submitButton('<i class="fas fa-check"></i> Simpan Jawaban Disetujui', [
                                'class' => 'btn btn-danger','name' => 'selected-jawaban','value' => 1]) ?>
                        <?php endif; ?>

                        <?php if (PpidHelper::isPpidStaff()): ?>
                            <?php $this->registerJs("\n            function updateChecklistButtons() {\n                let formulir = $('input[name=\"checklist_formulir\"]:checked').val();\n                let ktp = $('input[name=\"checklist_ktp\"]:checked').val();\n                if (formulir === 'Y' && ktp === 'Y') {\n                    $('#btn-lanjut').show();\n                    $('#btn-ajukan').hide();\n                    $('#btn-catatan').hide();\n                } else {\n                    $('#btn-lanjut').hide();\n                    $('#btn-ajukan').show();\n                    $('#btn-catatan').show();\n                }\n            }\n            $('.checklist-radio').on('change', updateChecklistButtons);\n            updateChecklistButtons();\n        "); ?>
                        <?php endif; ?>

                    </div>
                    <?php endif; ?>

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

   <?php if (!empty($model->tracers)): ?>
    <div class="card border-primary mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Tracking Permohonan Informasi</h5>
        </div>
        <div class="card-body p-0">
            <ul class="list-group list-group-flush">
                <?php foreach ($model->tracers as $tracer): ?>
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-secondary text-dark">
                                <i class="bi bi-clock"></i> <?= Yii::$app->formatter->asDatetime($tracer->change_at) ?>
                            </span>
                            <span class="badge <?= PpidHelper::getStatusBadgeClass($tracer->status) ?>">
                                <?= Html::encode($tracer->status) ?>
                            </span>
                        </div>
                        <?php if (!empty($tracer->catatan)): ?>
                            <div class="mt-2 text-muted small">
                                <?= nl2br(Html::encode($tracer->catatan)) ?>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>


</div>
<?php
$this->registerJs(<<<JS
    $(document).on('input', '.only-numeric', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16); // hanya angka, max 16 digit
    });
    $(document).on('input', '.only-telepon', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 12); // hanya angka dan max 12 digit
    });
JS);
?>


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

function toggleAlasanPenolakan() {
    const status = $('#permohonaninformasi-status_verifikasi').val();
    if (status === 'Ditolak') {
        $('#alasan-penolakan-wrapper').show();
    } else {
        $('#alasan-penolakan-wrapper').hide();
    }
}

$('#permohonaninformasi-status_verifikasi').on('change', toggleAlasanPenolakan);
toggleAlasanPenolakan(); // panggil saat load awal

JS);
?>


