<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\KeberatanInformasi $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="keberatan-informasi-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id_permohonan')->textInput() ?>

    <?= $form->field($model, 'alasan')->textInput() ?>

    <?= $form->field($model, 'kronologi')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'upload_surat_keberatan')->textInput() ?>

    <?= $form->field($model, 'dikuasakan')->textInput() ?>

    <?= $form->field($model, 'nama_kuasa')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'alamat_kuasa')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'telepon_kuasa')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'upload_identitas_kuasa')->textInput() ?>

    <?= $form->field($model, 'upload_surat_kuasa')->textInput() ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
