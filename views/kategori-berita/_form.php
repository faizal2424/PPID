<?php

use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use app\models\KategoriBerita;

$listKategori = ArrayHelper::map(
    KategoriBerita::find()->orderBy('nama')->all(),
    'id',
    'nama'
);
/** @var yii\web\View $this */
/** @var app\models\Kategori $model */
/** @var array $listKategori */

?>

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title"><?= $model->isNewRecord ? 'Tambah Kategori' : 'Edit Kategori' ?></h3>
    </div>

    <?php $form = ActiveForm::begin([
        'type' => ActiveForm::TYPE_HORIZONTAL,
         'enableAjaxValidation' => true,
        'formConfig' => ['labelSpan' => 2, 'deviceSize' => ActiveForm::SIZE_MEDIUM],
    ]); ?>

    <div class="card-body">

        <?= $form->field($model, 'nama')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'parent_id')->widget(Select2::class, [
            'data' => $listKategori,
            'options' => [
                'placeholder' => '-- Pilih Kategori Induk (Opsional) --',
            ],
            'pluginOptions' => [
                'allowClear' => true,
               
            ],
        ]) ?>

    </div>

    <div class="card-footer">
        <?= Html::submitButton($model->isNewRecord ? 'Simpan' : 'Perbarui', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Batal', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

