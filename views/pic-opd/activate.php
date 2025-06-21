<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Opd; // Pastikan model Opd kamu sesuai namespace
use kartik\select2\Select2;
use app\helpers\OpdHelper;

$this->title = 'Aktivasi PIC OPD';
$this->params['breadcrumbs'][] = $this->title;

// Ambil data OPD sebagai dropdown
$opdList = OpdHelper::getSelect2ListWithDisabled(); // Untuk Select2

?>

<div class="card">
    <div class="card-body login-card-body">

        <center><h3><?= Html::encode($this->title) ?></h3></center>
        <p class="login-box-msg">Silakan lengkapi data PIC OPD Anda untuk melanjutkan penggunaan sistem:</p>

        <?php $form = \yii\bootstrap4\ActiveForm::begin(['id' => 'pid-opd-form']) ?>

        <?= $form->field($model, 'opd_id')->label('Nama OPD')->widget(\kartik\select2\Select2::class, [
            'data' => [], // kosongkan, karena data via pluginOptions['data']
            'options' => ['placeholder' => '-- Pilih OPD --'],
            'pluginOptions' => [
                'data' => $opdList, // langsung isi dari helper
                'allowClear' => true,
            ],
        ]) ?>


        <?= $form->field($model, 'nama_pic')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'nomor_wa_pic')->textInput(['maxlength' => true, 'placeholder' => 'Contoh: 081234567890']) ?>
        
        <?= $form->field($model, 'email')->textInput(['maxlength' => true, 'placeholder' => 'Contoh: ppid@contoh.com']) ?>

        <?= Html::submitButton('<i class="fas fa-fingerprint mr-2"></i> Simpan Data', ['class' => 'btn btn-primary btn-block']) ?>
        <?php \yii\bootstrap4\ActiveForm::end(); ?>
        <div class="social-auth-links text-center mb-3">
            <p>- atau -</p>
            <?= Html::a('<i class="fas fa-sign-out-alt"></i> Keluar', ['/user/logout'], ['data-method' => 'post', 'class' => 'btn btn-block btn-danger', 'title' => 'Keluar']) ?>
        </div>
    </div>
</div>
