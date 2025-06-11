<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\ckeditor\CKEditor;
use kartik\file\FileInput;
use yii\helpers\Url;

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
    <div class="card-header bg-danger text-white">
        <h4 class="mb-0">Form Verifikasi Permohonan Informasi</h4>
    </div>

    <div class="card-body">
        <?php if ($isNotPpidDinas) { ?>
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
                <td><?= $model->hasil_jawaban ?></td>
            </tr>
            <tr>
                <th>Pesan dari PPID Dinas</th>
                <td><?= $model->pesan_admin ?></td>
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
                    <strong><?= Yii::$app->formatter->asDatetime($history->created_at) ?></strong><br>
                    <?= nl2br(Html::encode($history->catatan)) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
<?php endif; ?>
