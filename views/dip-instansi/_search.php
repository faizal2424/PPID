<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\search\DipInstansi $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="informasi-publik-instansi-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'judul') ?>

    <?= $form->field($model, 'kategori_id') ?>

    <?= $form->field($model, 'isi_informasi') ?>

    <?= $form->field($model, 'pejabat_menguasai') ?>

    <?php // echo $form->field($model, 'penanggung_jawab') ?>

    <?php // echo $form->field($model, 'waktu_pembuatan') ?>

    <?php // echo $form->field($model, 'bentuk_informasi') ?>

    <?php // echo $form->field($model, 'waktu_penyimpanan') ?>

    <?php // echo $form->field($model, 'jenis_media') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
