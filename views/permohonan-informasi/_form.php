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
             <?php //echo $form->errorSummary($model, ['class' => 'alert alert-danger']) ?>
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
                            'maxlength' => 13,
                            'pattern' => '^08\d{8,11}$', // harus diawali 08 dan total 10–13 digit
                            'title' => 'Nomor telepon harus terdiri dari 10–13 digit dan diawali 08',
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
                        <?php if ($isDisabled): ?>
                            <?= Html::hiddenInput(Html::getInputName($model, 'cara_memperoleh'), $model->cara_memperoleh) ?>
                            <?= Html::hiddenInput(Html::getInputName($model, 'salinan_informasi'), $model->salinan_informasi) ?>
                            <?= Html::hiddenInput(Html::getInputName($model, 'cara_mendapatkan'), $model->cara_mendapatkan) ?>
                        <?php endif; ?>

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
                        <?php if($model->status_verifikasi == 'Disetujui'): ?>
                            <div class="callout callout-success">
                                <h5><i class="fas fa-check-circle"></i> Permohonan Selesai.</h5>
                                <p> Permohonan telah <em>Disetujui dan Selesai</em>.</p>
                            </div>
                         <?php else: ?>   
                        <!-- Checklist Dokumen: PPID Dinas -->
                        <?php if ((PpidHelper::isPpidDinas() || PpidHelper::isPpidUtama()) && !$isLengkap): ?>
                            <h5><b>Checklist Kelengkapan Dokumen</b></h5>
                            <div class="alert alert-warning">🔎 Dalam proses verifikasi oleh PPID Staff</div>
                            <?php if($model->checklist_formulir == 'N' || $model->checklist_ktp == 'N'): ?>
                                <?php
                                $checklistLabels = [
                                    'checklist_formulir' => 'Formulir Permohonan',
                                    'checklist_ktp' => 'KTP Pemohon',
                                ];

                                $invalidChecklist = [];

                                foreach ($checklistLabels as $attribute => $label) {
                                    if ($model->$attribute === 'N') {
                                        $invalidChecklist[] = $label;
                                    }
                                }
                                ?>

                                <?php if (!empty($invalidChecklist)): ?>
                                    <div class="callout callout-warning">
                                        <p><i class="fas fa-exclamation-circle"></i> Checklist belum sesuai: <strong><?= implode(', ', $invalidChecklist) ?></strong>.</p>
                                        <?php if ($model->catatan_pemohon): ?>
                                            <p><em>Catatan ke Pemohon: <?= Html::encode($model->catatan_pemohon) ?></em></p>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            <?php endif;  ?>
                        <?php endif; ?>

                       

                        <!-- Checklist Dokumen: PPID Staff -->
                        <?php if (PpidHelper::isPpidStaff()): ?>
                            <?php if (!$isLengkap && $model->respon_status == 1 && !empty($model->respon_pemohon)): ?>
                                <div class="callout callout-warning">
                                        <h5><i class="fas fa-check-circle"></i> Perbaikan Dokumen </h5>
                                        <p>Pemohon telah memperbaiki kelengkapan dokumen. Silakan validasi ulang.</p>
                                </div>
                            <?php endif; ?>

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
                                    

                                    <?php 
                                        $jawabanOpd = JawabanPermohonan::find()
                                            ->where(['permohonan_id' => $model->id])
                                            ->andWhere(['opd_id' => Yii::$app->user->identity->profile->opd_id])
                                            ->one();
                                        ?>
                                        <?php if ($jawabanOpd && $jawabanOpd->status === 'Disetujui'): ?>
                                            <div class="callout callout-success">
                                                <h5><i class="fas fa-check-circle"></i> Jawaban Disetujui</h5>
                                                <p>Jawaban telah <em>Disetujui</em>. Menunggu finalisasi dan pengiriman ke pemohon.</p>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($jawabanOpd && $jawabanOpd->status != 'Disetujui'): ?>    
                                            <div class="callout callout-success">
                                                <h5><i class="fas fa-check-circle"></i> Jawaban Dikirim</h5>
                                                <p>Jawaban telah <em>Disimpan</em>. Menunggu validasi oleh petugas.</p>
                                            </div>
                                        <?php endif; ?>
                                        
                                            <?php if ($jawabanOpd && $jawabanOpd->catatan != ''): ?>    
                                            <div class="callout callout-warning">
                                                <?php if(!empty($jawabanOpd->catatan)): ?>
                                                    <h5><i class="fas fa-envelope-open-text"></i> Revisi Jawaban</h5>
                                                    <p>Jawaban memerlukan <em>Revisi</em>. </p>
                                                    <blockquote><b><?= $jawabanOpd->catatan ?></b></blockquote>
                                                    <!-- tambah button ke jawaban yang akan direvisi -->
                                                    <?= Html::a('<i class="fas fa-hand-point-right"></i> Perbaiki jawaban permohonan',
                                                 ['jawaban', 'uuid' => $model->uuid], ['class' => 'btn btn-warning']) ?>
                                                <?php else: ?>
                                                    <h5><i class="fas fa-envelope-open-text"></i> Revisi Jawaban Dikirim</h5>
                                                    <p>Menunggu <em>Validasi</em> PIC PPID Utama. </p>
                                                    <?= Html::a('<i class="fas fa-hand-point-right"></i> Lihat jawaban permohonan',
                                                 ['jawaban', 'uuid' => $model->uuid], ['class' => 'btn btn-warning']) ?>
                                                <?php endif; ?>

                                            </div>
                                        <?php endif; ?>
                                                

                                    <?php if (!$jawabanOpd): ?>
                                    <p><b>Jawab Langsung</b></p>
                                    <?= Html::a('<i class="fas fa-hand-point-right"></i> Lanjutkan jawaban permohonan',
                                        ['jawaban', 'uuid' => $model->uuid], ['class' => 'btn btn-primary btn-block']) ?>
                                    <?php endif; ?>
                                    
                                <?php endif; ?>
                            </div>
                        <?php elseif (PpidHelper::isPpidStaff()): ?>
                            <?= Html::submitButton('<i class="fas fa-check"></i> Dokumen Lengkap', [
                                'class' => 'btn btn-success', 'id' => 'btn-lanjut', 'name' => 'dokumen-lengkap', 'value' => 1]) ?>
                        <?php endif; ?>

                         <!-- Checklist Dokumen: PPID Utama -->
                        <?php if (PpidHelper::isPpidUtama() && $isLengkap): ?>
                                <?php 
                                    // Tidak perlu json_decode karena sudah array
                                    $opdTarget = is_array($model->opd_id) ? array_map('intval', $model->opd_id) : [];
                                    $jumlahOpd = count($opdTarget);

                                    $jawabanOpd = JawabanPermohonan::find()->where(['permohonan_id' => $model->id])->all();
                                    $jumlahJawaban = count($jawabanOpd);
                                    $jumlahDisetujui = count(array_filter($jawabanOpd, fn($j) => $j->status === 'Disetujui'));
                                ?>
                                <?php if ($jumlahJawaban == $jumlahOpd && $jumlahJawaban === $jumlahDisetujui): ?>
                                    <div class="callout callout-success">
                                        <h5><i class="fas fa-check-circle"></i> Semua Jawaban Disetujui</h5>
                                        <p>Semua jawaban dari OPD telah <em>Disetujui</em> oleh Staff. Silakan finalisasi dan kirim ke pemohon.</p>
                                    </div>
                                    <?= Html::submitButton('<i class="fas fa-check"></i> Finalisasi Jawaban', [
                                'class' => 'btn btn-danger','name' => 'finalisasi-jawaban','value' => 1,'data-method' => 'post','data-confirm' => 'Yakin ingin Finalisasi Jawaban dan kirim ke Pemohon ?']) ?>
                                    <?php elseif ($jumlahJawaban > 0): ?>
                                        <div class="callout callout-warning">
                                            <h5><i class="fas fa-envelope-open-text"></i> Jawaban OPD Sebagian</h5>
                                            <p>Beberapa jawaban dari OPD telah tersedia, namun masih menunggu validasi atau perbaikan.</p>
                                        </div>
                                    <?php else: ?>
                                        <div class="callout callout-info">
                                            <h5><i class="fas fa-envelope"></i> Jawaban OPD Belum Tersedia</h5>
                                            <p>Belum ada jawaban dari OPD. Menunggu validasi atau perbaikan lebih lanjut.</p>
                                        </div>
                                    <?php endif; ?>
                        <?php endif; ?>

                        <!-- Pilih jawaban OPD -->
                        <?php if (PpidHelper::isPpidStaff() && $isLengkap && !empty($model->opd_id)): ?>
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
                                if ($checked) {
                                    $cardClass = 'alert-light border-success';
                                } elseif ($status === 'Revisi') {
                                    $cardClass = 'bg-warning-subtle border-warning';
                                } else {
                                    $cardClass = 'bg-light border-danger';
                                }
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
                                            <br><?= Html::tag('span', $status === 'Disetujui' ? 'Disetujui' : ($status === 'Revisi' ? 'Revisi '  : 'Belum divalidasi'), [
                                                'class' => 'badge ' . ($status === 'Disetujui' ? 'badge-success' : ($status === 'Revisi' ? 'badge-warning' : 'badge-secondary'))
                                            ]) ?>
                                            <?= ($status == 'Revisi' && empty($jawaban->catatan)) ? '<span class="badge badge-danger">Check Ulang</span>' : '' ?>
                                            <?= $jawaban->updated_at
                                                ? '<small class="text-muted"><i class="fas fa-clock"></i> ' . date('d-m-Y H:i', strtotime($jawaban->updated_at)) . '</small>'
                                                : '' ?>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($sudah): ?>
                                        <div class="align-items-center gap-4">
                                            <?= Html::a(
                                                'Lihat Jawaban',
                                                ['jawaban', 'uuid' => $model->uuid, 'opd' => $opd->id],
                                                ['class' => 'btn btn-sm btn-info mr-3']
                                            ) ?>
                                            &nbsp;
                                            <?= $status === 'Disetujui'
                                                ? Html::checkbox("selected_opd_ids[]", $checked, [
                                                    'value' => $opd->id,
                                                    'label' => false,
                                                    'class' => 'form-check-input mt-0' // agar lebih sejajar vertikal
                                                ])
                                                : '<span class="text-muted ms-2"><i class="fas fa-ban"></i></span>' ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>

                            <!-- cek semua jawaban apakah sudah  -->
                            <?= Html::submitButton('<i class="fas fa-check"></i> Simpan Jawaban Disetujui', [
                                'class' => 'btn btn-primary','name' => 'selected-jawaban','value' => 1,'data-method' => 'post','data-confirm' => 'Yakin ingin simpan dan kirim jawaban ini untuk Finalisasi oleh PPID Utama?']) ?>
                        <?php else: 
                            $jawabanTanpaOpd = JawabanPermohonan::find()
                                ->where(['permohonan_id' => $model->id])
                                ->one();
                            ?>   
                                
                            <?php if (!$jawabanTanpaOpd && PpidHelper::isPpidStaff()):?>
                                <br>
                            <p><b>Jawab Langsung</b></p>
                            <?= Html::a('<i class="fas fa-hand-point-right"></i> Lanjutkan jawaban permohonan',
                                ['jawaban', 'uuid' => $model->uuid], ['class' => 'btn btn-primary btn-block']) ?>
                            <?php endif; ?>    
                        <?php endif; ?>
                        

                        <?php if (PpidHelper::isPpidStaff()): ?>
                            <?php
                                $this->registerJs(<<<JS
                                function updateChecklistButtons() {
                                    let formulir = $('input[name="checklist_formulir"]:checked').val();
                                    let ktp = $('input[name="checklist_ktp"]:checked').val();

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
                                JS
                                );
                                ?>

                        <?php endif; ?>
                    <?php endif; ?>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
           <?php if(!$isDisabled || !PpidHelper::isPpidDinas()): ?>                      
            <div class="card-footer">
                <div class="form-group">
                    <?= Html::submitButton('<i class="fas fa-save"></i> ' . Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
                    <?= Html::a('<i class="fas fa-arrow-left"></i> Kembali', ['index'], ['class' => 'btn btn-secondary float-right ml-2']) ?>
                </div>
            </div>
            <?php endif; ?>                    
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
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13); // hanya angka dan max 13 digit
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


