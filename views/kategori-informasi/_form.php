<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\KategoriInformasi;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use yii\web\JsExpression;

/** @var yii\web\View $this */
/** @var app\models\KategoriInformasi $model */
/** @var yii\widgets\ActiveForm $form */

$items = KategoriInformasi::find()
    ->where(['<>', 'id', $model->id ?? 0])
    ->orderBy('urutan ASC')
    ->all();

$parentItems = [0 => 'Tanpa Induk']; // Untuk opsi tanpa induk

foreach ($items as $item) {
    $label = $item->nama;
    if ($item->parent_id === 0) {
        // Tandai item root agar nanti bisa dibuat bold
        $label = '[ROOT] ' . $label;
    }
    $parentItems[$item->id] = $label;
}
?>

<div class="kategori-informasi-form card card-body">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'parent_id')->widget(Select2::classname(), [
        'data' => $parentItems,
        'options' => [
            'placeholder' => 'Pilih Kategori Induk (opsional)',
        ],
        'pluginOptions' => [
            'escapeMarkup' => new JsExpression("function (markup) { return markup; }"),
            'templateResult' => new JsExpression("
                function(data) {
                    if (!data.id) return data.text;
                    if (data.text.startsWith('[ROOT]')) {
                        return '<strong>' + data.text.replace('[ROOT] ', '') + '</strong>';
                    }
                    if (data.id === '0') {
                        return '<strong>' + data.text + '</strong>';
                    }
                    return data.text;
                }
            "),
            'templateSelection' => new JsExpression("
                function(data) {
                    if (!data.id) return data.text;
                    if (data.text.startsWith('[ROOT]')) {
                        return '<strong>' + data.text.replace('[ROOT] ', '') + '</strong>';
                    }
                    if (data.id === '0') {
                        return '<strong>' + data.text + '</strong>';
                    }
                    return data.text;
                }
            "),
            'allowClear' => true,
        ],
    ]) ?>



    <?= $form->field($model, 'nama')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'kode')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'urutan')->textInput(['type' => 'number']) ?>

    <?= $form->field($model, 'keterangan')->textarea(['rows' => 3]) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton($model->isNewRecord ? 'Tambah' : 'Update', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Kembali', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
