<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\ckeditor\CKEditor;
use kartik\file\FileInput;
use yii\helpers\Url;

$this->title = 'Verifikasi Permohonan Informasi';

?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Form Verifikasi Permohonan Informasi</h4>
    </div>

    <div class="card-body">
        <?php $form = ActiveForm::begin([
            'options' => ['enctype' => 'multipart/form-data']
        ]); ?>

        <?= $form->field($model, 'permohonan_id')->hiddenInput()->label(false) ?>

        <div class="form-group">
            <label>Kode Permohonan</label>
            <input type="text" class="form-control" value="<?= Html::encode($model->permohonan->kode_permohonan ?? '-') ?>" readonly>
        </div>

        <?= $form->field($model, 'hasil_jawaban')->dropDownList([
            'Disetujui' => 'Disetujui',
            'Ditolak' => 'Ditolak',
        ], ['prompt' => 'Pilih Hasil']) ?>

        <?= $form->field($model, 'draft_jawaban')->widget(CKEditor::class, [
            'options' => ['rows' => 6],
            'preset' => 'basic'
        ]) ?>

        <?= $form->field($model, 'pesan_admin')->textarea(['rows' => 3]) ?>

        <?= $form->field($model, 'lampiran[]')->widget(FileInput::class, [
            'options' => ['multiple' => true, 'accept' => '.pdf'],
            'pluginOptions' => [
                'initialPreview' => $model->getLampiranUrl(), // method untuk ambil url lampiran
                'initialPreviewAsData' => true,
                'initialPreviewConfig' => $model->getLampiranPreviewConfig(), // title/download delete url
                'overwriteInitial' => false,
                'showUpload' => false,
                'allowedFileExtensions' => ['pdf'],
                'fileActionSettings' => [
                    'showDownload' => true,
                    'showRemove' => true,
                    'showZoom' => true,
                ],
            ]
        ]) ?>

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
