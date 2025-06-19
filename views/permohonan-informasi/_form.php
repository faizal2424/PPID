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
$isLengkap = $model->isDokumenLengkap();

$isDisabled = (PpidHelper::isPpidDinas() || PpidHelper::isPpidUtama()) &&
    !Yii::$app->user->can('updateOwnPermohonan', ['model' => $model]);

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
                                'options' => ['placeholder' => 'OPD', 'multiple' => true, 'autocomplete' => 'off'],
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
                            'maxlength' => true,
                            'pattern' => '\d+',
                            'title' => 'Hanya boleh angka',
                            'inputmode' => 'numeric',
                            'readonly' => $isDisabled
                        ]) ?>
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
                            'maxlength' => true,
                            'pattern' => '\d+',
                            'title' => 'Hanya boleh angka',
                            'inputmode' => 'numeric',
                            'readonly' => $isDisabled
                        ]) ?>

                        <?= $form->field($model, 'pekerjaan')->textInput(['maxlength' => true,'readonly' => $isDisabled]) ?>
                    </div>

                    <div class="<?= $model->isNewRecord ? 'col-md-6' : 'col-md-4' ?>">
                        <?= $form->field($model, 'tanggal_permohonan')->widget(DatePicker::class, [
                            'options' => ['placeholder' => 'Pilih tanggal permohonan...','readonly' => $isDisabled],
                            'pluginOptions' => [
                                'autoclose' => true,
                                'format' => 'yyyy-mm-dd',
                                'todayHighlight' => true,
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
                                $disabledAttr = $isDisabled ? 'readonly' : '';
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
                                $disabledAttr = $isDisabled ? 'readonly' : '';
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
                                $disabledAttr = $isDisabled ? 'readonly' : '';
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
                    <!-- colom checklist staff -->
                    <?php if (!$model->isNewRecord): ?>
                    <div class="col-md-4">

                        <?php if ($isLengkap): ?>
                            <div id="btn-lanjut" class="mt-3">
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle"></i> Dokumen lengkap
                                </div>

                                <?= $form->field($model, 'kode_permohonan')->textInput(['maxlength' => true, 'readonly' => true]) ?>
                                <?= $form->field($model, 'batas_waktu')->textInput(['readonly' => true, 'value' => $model->getBatasWaktu()]) ?>

                                <?php if (PpidHelper::isPpidDinas()): ?>
                                    <p><b>Jawab Langsung</b></p>
                                    <?= Html::a('<i class="fas fa-hand-point-right"></i> Lanjutkan jawaban permohonan', ['jawaban', 'uuid' => $model->uuid], ['class' => 'btn btn-primary btn-block']) ?>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <?php if (PpidHelper::isPpidStaff()): ?>
                                <?= Html::submitButton('<i class="fas fa-check"></i> Dokumen Lengkap', [
                                    'class' => 'btn btn-success', 'id' => 'btn-lanjut', 'name' => 'dokumen-lengkap', 'value' => 1
                                ]) ?>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if (PpidHelper::isPpidUtama()): ?>

                            <?php if (!$isLengkap): ?>
                                <div class="alert alert-warning">🔎 Dalam proses verifikasi oleh PPID Staff</div>

                            <?php else: ?>
                                
                                <?php
                                $jawabanOpd = \app\models\JawabanPermohonan::find()
                                    ->where(['permohonan_id' => $model->id])
                                    ->all();

                                $jumlahJawaban = count($jawabanOpd);
                                $jumlahDisetujui = 0;

                                foreach ($jawabanOpd as $jawaban) {
                                    if ($jawaban->status === 'Disetujui') {
                                        $jumlahDisetujui++;
                                    }
                                }
                                ?>

                                <?php if ($jumlahJawaban > 0 && $jumlahJawaban === $jumlahDisetujui): ?>
                                    <div class="alert alert-warning">
                                        ✅ Semua jawaban dari OPD telah *Disetujui*. Silakan finalisasi dan kirim ke pemohon.
                                    </div>
                                <?php elseif ($jumlahJawaban > 0): ?>
                                    <div class="alert alert-info">
                                        📨 Jawaban OPD sebagian tersedia. Menunggu validasi atau perbaikan.
                                    </div>
                                <?php endif; ?>

                            <?php endif; ?>

                        <?php endif; ?>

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
                                        <tr>
                                            <td>Formulir Permohonan</td>
                                            <td class="text-center"><?= Html::radio('checklist_formulir', $model->checklist_formulir === 'Y', ['value' => 'Y', 'class' => 'checklist-radio']) ?></td>
                                            <td class="text-center"><?= Html::radio('checklist_formulir', $model->checklist_formulir === 'N', ['value' => 'N', 'class' => 'checklist-radio']) ?></td>
                                        </tr>
                                        <tr>
                                            <td>Fotokopi KTP</td>
                                            <td class="text-center"><?= Html::radio('checklist_ktp', $model->checklist_ktp === 'Y', ['value' => 'Y', 'class' => 'checklist-radio']) ?></td>
                                            <td class="text-center"><?= Html::radio('checklist_ktp', $model->checklist_ktp === 'N', ['value' => 'N', 'class' => 'checklist-radio']) ?></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <?= Html::textarea('catatan_pemohon', $model->catatan_pemohon, [
                                    'class' => 'form-control', 'rows' => 4, 'id' => 'btn-catatan', 'placeholder' => 'Masukan catatan untuk pemohon'
                                ]) ?>

                                <?= Html::submitButton('Ajukan Perbaikan ke Pemohon', [
                                    'class' => 'btn btn-primary mt-2', 'id' => 'btn-ajukan', 'name' => 'perbaikan-dokumen', 'value' => 1, 'style' => 'display:none'
                                ]) ?>
                            </div>
                        <?php endif; ?>

                        


                        <?php if (PpidHelper::isPpidStaff()): ?>
                            <hr>
                            <p><b>Pilih Jawaban OPD yang Disetujui</b></p>

                            <?php
                            $opdIds = is_array($model->opd_id) ? $model->opd_id : json_decode($model->opd_id, true);
                            if (!$opdIds || !is_array($opdIds)) {
                                echo '<div class="alert alert-secondary p-2 mb-0">(Tidak ada data OPD)</div>';
                            } else {
                                $jawabanOpd = \app\models\JawabanPermohonan::find()
                                    ->where(['permohonan_id' => $model->id])
                                    ->indexBy('opd_id')
                                    ->all();

                                $opds = \app\models\Opd::find()->where(['id' => $opdIds])->all();
                                foreach ($opds as $opd) {
                                    $sudah = isset($jawabanOpd[$opd->id]);
                                    $jawaban = $jawabanOpd[$opd->id] ?? null;
                                    $checked = $jawaban && $jawaban->is_selected_by_ppid_staff ? 'checked' : '';
                                    $status = $jawaban->status ?? null;

                                    if ($jawaban && $jawaban->is_selected_by_ppid_staff) {
                                        $cardClass = 'alert alert-light border p-2 mb-2 bg-white border-success';
                                    } elseif ($status === 'Revisi') {
                                        $cardClass = 'alert alert-light border p-2 mb-2 bg-warning-subtle border-warning';
                                    } else {
                                        $cardClass = 'alert alert-light border p-2 mb-2 bg-light border-danger';
                                    }

                                    echo "<div class=\"$cardClass\">";
                                    echo '<div class="d-flex justify-content-between align-items-center">';
                                    echo '<div>';
                                    echo '🏢 <strong>' . Html::encode($opd->nama_opd) . '</strong> ';
                                    echo $sudah
                                        ? '<span class="badge badge-success">Sudah menjawab</span>'
                                        : '<span class="badge badge-warning">Belum menjawab</span>';
                                    echo '<br><small class="text-muted">👤 ' . Html::encode($opd->pic->name ?? '(Tidak ada PIC)') . '</small>';
                                    if($sudah){
                                    $status = $jawaban->status ?? null;
                                    if ($status === 'Disetujui') {
                                        $statusLabel = '<span class="badge badge-success">Disetujui</span>';
                                    } elseif ($status === 'Revisi') {
                                        $statusLabel = '<span class="badge badge-warning">Revisi</span>';
                                    } else {
                                        $statusLabel = '<span class="badge badge-secondary">Belum divalidasi</span>';
                                    }

                                    $tanggalVerif = $jawaban && $jawaban->updated_at
                                        ? '<small class="text-muted"><i class="fas fa-clock"></i> ' . date('d-m-Y H:i', strtotime($jawaban->updated_at)) . '</small>'
                                        : '';

                                    echo '<br>'.$statusLabel . ' ' . $tanggalVerif;
                                    }
                                    echo '</div>';
                                    if ($sudah) {
                                        echo '<div>';
                                        echo Html::a('<i class="fas fa-eye"></i> Lihat Jawaban', ['jawaban', 'uuid' => $model->uuid, 'opd' => $opd->id], ['class' => 'btn btn-sm btn-info no-underline mr-2']);

                                        if ($jawaban->status === 'Disetujui') {
                                            echo Html::checkbox("selected_opd_ids[]", $checked, ['value' => $opd->id]);
                                        } else {
                                            echo '<span class="text-muted"><i class="fas fa-ban"></i></span>';
                                        }

                                        echo '</div>';
                                    }

                                    echo '</div>';
                                    echo '</div>';
                                }
                            }
                            ?>

                            <?= Html::submitButton('<i class="fas fa-check"></i> Simpan Jawaban Disetujui', ['class' => 'btn btn-danger','name' => 'selected-jawaban','value' => 1]) ?>
                        <?php endif; ?>


                        <?php if (PpidHelper::isPpidStaff()): ?>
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


