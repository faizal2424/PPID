<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\components\PpidHelper;
use yii\helpers\Url;


?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
if ($model->respon_status == 1) {
    $cekStatusUrl = Yii::$app->params['webpages'] . '/cek-status-permohonan';
    $this->registerJs(<<<JS
        Swal.fire({
            icon: 'info',
            title: 'Info!',
            text: 'Dokumen sudah diperbarui , menunggu proses validasi Petugas !',
            confirmButtonText: 'OK'
        }).then(function() {
            window.location.href = '$cekStatusUrl';
        });
    JS);
}

if (Yii::$app->session->hasFlash('kelengkapanTersimpan')) {
    $cekStatusUrl = Yii::$app->params['webpages'] . '/cek-status-permohonan';
    $this->registerJs(<<<JS
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Dokumen berhasil diperbarui. Petugas akan memvalidasi pada hari kerja max 24 jam .Terima kasih.',
            confirmButtonText: 'OK'
        }).then(function() {
            window.location.href = '$cekStatusUrl';
        });
    JS);
}

?>
<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-edit"></i> Lengkapi Dokumen Permohonan</h3>
    </div>
    <div class="card-body">

        <?php
        $showFormulirFields = $model->checklist_formulir === 'N';
        $showKtpField = $model->checklist_ktp === 'N';

        // Jika formulir belum lengkap, tampilkan input rinciannya
        if ($showFormulirFields) {
            echo $form->field($model, 'rincian_informasi')->textarea(['rows' => 3]);
            echo $form->field($model, 'tujuan_penggunaan')->textarea(['rows' => 3]);
        }

        // Jika KTP belum lengkap, tampilkan input file KTP
        if ($showKtpField) {
            echo PpidHelper::renderFileInput($form, $model, 'ktp_pribadi', 'Unggah KTP Pemohon');
        }

        // Catatan tambahan jika semua belum lengkap
        if ($showFormulirFields && $showKtpField) {
            echo Html::tag('p', 'Silakan lengkapi informasi dan unggah dokumen yang diminta.', ['class' => 'text-muted']);
        }
        ?>

        <div class="form-group mt-3">
            <?= Html::submitButton('<i class="fas fa-save"></i> Kirim Pembaruan', ['class' => 'btn btn-primary']) ?>
        </div>
    </div>
</div>

<?php ActiveForm::end(); ?>
