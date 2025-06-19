<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\ckeditor\CKEditor;
use kartik\file\FileInput;
use yii\helpers\Url;
use app\components\PpidHelper;

$this->title = 'Verifikasi Permohonan Informasi';
$isNotPpidDinas = !Yii::$app->user->can('ppid-dinas');
$isPpidDinas = Yii::$app->user->can('ppid-dinas');
 if (!empty($model->histories)) {
    $cols = 'col-md-8';
 } else { 
    $cols = 'col-md-12';
 }

?>

<div class="card">
    <div class="card-header <?= (($model->status == 'Disetujui') && ($model->permohonan->status_verifikasi == 'Disetujui')) ? 'bg-success' : 'bg-danger' ?> text-white">
        <h4 class="mb-0">Form Verifikasi Permohonan Informasi ( <?= $model->permohonan->status_verifikasi ?? '-'?> )</h4>
    </div>

    <div class="card-body">
        
        <?= Html::a('<i class="fas fa-arrow-left"></i> Kembali', ['index'], ['class' => 'btn btn-secondary mb-2']) ?>

        <?php if (PpidHelper::isPpidStaff()) { ?>
        <table class="table table-bordered table-condensed">
            <tr>
                <th>Nomor Surat</th>
                <td><?= $model->permohonan->nomor_pendaftaran ?></td>
            </tr>
            <tr>
                <th>Kode Permohonan</th>
                <td><?= $model->permohonan->kode_permohonan ?></td>
            </tr>
            <tr>
                <th>Tujuan Penggunaan</th>
                <td><?= $model->permohonan->tujuan_penggunaan ?></td>
            </tr>
            <tr>
                <th>Rincian Informasi</th>
                <td><?= $model->permohonan->rincian_informasi ?></td>
            </tr>
            <tr>
                <th>Hasil Jawaban Permohonan</th>
                <td>
                    <?php if ($model->hasil_jawaban === 'Disetujui'): ?>
                        <span class="badge bg-success"><?= Html::encode($model->hasil_jawaban) ?></span>
                    <?php elseif ($model->hasil_jawaban === 'Ditolak'): ?>
                        <span class="badge bg-danger"><?= Html::encode($model->hasil_jawaban) ?></span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Belum Ditentukan</span>
                    <?php endif; ?>
                </td>
            </tr>
           <tr>
                <th>OPD</th>
                <td>
                    <?php
                    $opdIds = is_array($model->permohonan->opd_id)
                        ? $model->permohonan->opd_id
                        : json_decode($model->permohonan->opd_id, true);

                    if (!$opdIds || !is_array($opdIds)) {
                        echo '<div class="alert alert-secondary p-2 mb-0">(Tidak ada data OPD)</div>';
                    } else {
                        $opds = \app\models\Opd::find()->where(['id' => $opdIds])->all();
                        foreach ($opds as $opd) {
                            echo '<div class="alert alert-secondary p-2 mb-1">';
                            echo '🏢 <strong>' . Html::encode($opd->nama_opd) . '</strong><br>';
                            echo '👤 <small>PIC: ' . Html::encode($opd->pic->name ?? '(Tidak ada PIC)') . '</small>';
                            echo '</div>';
                        }
                    }
                    ?>
                </td>
            </tr>

            <tr>
                <th>Pesan dari PPID Dinas</th>
                <td>
                    <div class="alert alert-warning p-2 mb-0"><?= nl2br(Html::encode(($model->pesan_admin) ?? '-')) ?></div>
                </td>
            </tr>

        </table>
        <?php } ?>
        <?php $form = ActiveForm::begin([
            'options' => ['enctype' => 'multipart/form-data']
        ]); ?>
        <?= $form->field($model, 'permohonan_id')->hiddenInput()->label(false) ?>

        <?php if($isPpidDinas): ?>

        <div class="form-group">
            <label>Kode Permohonan</label>
            <input type="text" class="form-control" value="<?= Html::encode($model->permohonan->kode_permohonan ?? '-') ?>" readonly>
        </div>
        <?php endif; ?>

        <?php if($isPpidDinas): ?>
        <?= $form->field($model, 'hasil_jawaban')->dropDownList([
            'Disetujui' => 'Disetujui',
            'Ditolak' => 'Ditolak',
        ], [
            'prompt' => 'Pilih Hasil',
            'disabled' => $isNotPpidDinas,
        ]) ?>

        <?php 
        if ($model->isNewRecord && empty($model->draft_jawaban)) {
            $model->draft_jawaban = PpidHelper::getDraftTemplate($model);
        }
        ?>

        <?= $form->field($model, 'draft_jawaban')->widget(CKEditor::class, [
            'options' => ['rows' => 6],
            'preset' => 'basic'
        ]) ?>

        <?php endif;  ?>
        <?php if($isNotPpidDinas): ?>
            <?= $form->field($model, 'revisi_jawaban')->widget(CKEditor::class, [
            'options' => ['rows' => 6, 'value'=> ($model->revisi_jawaban) ?? $model->draft_jawaban],
            'preset' => 'basic'
        ]) ?>

        <?= $form->field($model, 'catatan')->widget(CKEditor::class, [
            'options' => ['rows' => 3],
            'preset' => 'basic'
        ]) ?>

        <?php endif; ?>

        <?php if($isPpidDinas): ?>
        <?= $form->field($model, 'pesan_admin')->textarea(['rows' => 3]) ?>
        <?php endif; ?>
       
        <?= $form->field($model, 'lampiran[]')->widget(FileInput::class, [
            'options' => [
                'multiple' => true,
                'accept' => '.pdf',
                // Tambahkan atribut disabled jika bukan ppid-dinas
                // 'disabled' => $isNotPpidDinas,
            ],
            'pluginOptions' => [
                'initialPreview' => $model->getLampiranUrl(),
                'initialPreviewAsData' => true,
                'initialPreviewConfig' => $model->getLampiranPreviewConfig(),
                'overwriteInitial' => false,
                'showUpload' => false,
                'allowedFileExtensions' => ['pdf'],
                'fileActionSettings' => [
                    'showDownload' => true,
                    'showRemove' => $isPpidDinas, // sembunyikan tombol remove
                    'showZoom' => true,
                ],
            ]
        ]) ?>

        <?php if ($isNotPpidDinas): ?>
            <!-- Hidden input agar tetap kirim data jika file sudah ada -->
            <?= Html::activeHiddenInput($model, 'lampiran[]') ?>
        <?php endif; ?>

        <?php if($isNotPpidDinas): ?>
        <?= $form->field($model, 'status')->dropDownList([
            'Revisi' => 'Revisi',
            'Disetujui' => 'Disetujui',
        ], [
            'prompt' => 'Pilih Status',
        ]) ?>
        <?php endif; ?>

        <div class="form-group mt-3">
            <?= Html::submitButton('<i class="fas fa-paper-plane"></i> Kirim Jawaban', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<?php if (!empty($model->histories)): ?>
<div class="card mt-4">
    <div class="card-header bg-secondary text-white">
        <strong>Riwayat Perbaikan Draf</strong>
    </div>
    <div class="card-body">
        <ul class="list-group">
            <?php foreach ($model->histories as $history): ?>
                <li class="list-group-item">
                    <div class="row" style="<?= ($isPpidDinas) ? 'background-color: #c4e1c4' : 'background-color: antiquewhite'?>; padding: 10px">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6">
                            <strong><?= $history->creator->profile->name ?></strong><br>
                            <div class="mb-2">
                                <label><b>History Draft:</b></label>
                                <?= Html::textarea('history_draft', Html::encode(strip_tags($history->history_draft)), [
                                    'class' => 'form-control',
                                    'readonly' => true, // atau gunakan 'disabled' => true
                                    'rows' => 5,
                                ]) ?>
                            </div>

                        </div>

                        <!-- Kolom Kanan -->
                        <div class="col-md-6 ">
                            <div><b>Tanggal:</b> <?= Yii::$app->formatter->asDatetime($history->created_at) ?></div>
                            <div class="mb-2">
                                <label><b>Revisi:</b></label>
                                <?= Html::textarea('revisi_draft', Html::encode(strip_tags($history->revisi_draft)), [
                                    'class' => 'form-control',
                                    'readonly' => true, // atau gunakan 'disabled' => true
                                    'rows' => 5,
                                ]) ?>
                            </div>
                            <div>
                                <b>Catatan:</b><br>
                                <div class="alert alert-warning p-2"><?= nl2br(Html::encode(strip_tags($history->catatan))) ?></div>
                            </div>


                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<?php endif; ?>
