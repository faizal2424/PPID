<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\search\Dip $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="daftar-informasi-publik-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'fk_opd') ?>

    <?= $form->field($model, 'nama_dokumen') ?>

    <?= $form->field($model, 'tanggal_dibuat') ?>

    <?= $form->field($model, 'update_at') ?>

    <?php // echo $form->field($model, 'dibuat_oleh') ?>

    <?php // echo $form->field($model, 'tipe_dokumen') ?>

    <?php // echo $form->field($model, 'tahun_dokumen') ?>

    <?php // echo $form->field($model, 'link_url') ?>

    <?php // echo $form->field($model, 'file_name') ?>

    <?php // echo $form->field($model, 'file_size') ?>

    <?php // echo $form->field($model, 'file_type') ?>

    <?php // echo $form->field($model, 'file_mime') ?>

    <?php // echo $form->field($model, 'jumlah_view') ?>

    <?php // echo $form->field($model, 'jumlah_download') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
