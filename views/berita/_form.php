<?php

use kartik\form\ActiveForm;
use kartik\select2\Select2;
use kartik\datetime\DateTimePicker;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\redactor\widgets\Redactor;
use app\models\Tag;

/** @var yii\web\View $this */
/** @var app\models\Berita $model */
/** @var array $listKategori */
/** @var app\models\Tag[] $listTag */
?>

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title"><?= $model->isNewRecord ? 'Tambah Berita' : 'Edit Berita' ?></h3>
    </div>

    <?php $form = ActiveForm::begin([
        'type' => ActiveForm::TYPE_HORIZONTAL,
        'formConfig' => [
            'labelSpan' => 3,
            'deviceSize' => ActiveForm::SIZE_MEDIUM
        ]
    ]); ?>

    <div class="card-body">
        <div class="row">
            <!-- Kolom Kiri (8) -->
            <div class="col-md-8">
                 <div class="form-group field-berita-kategori_id">
                    <?= $form->field($model, 'kategori_id')->widget(Select2::class, [
                        'data' => $listKategori,
                        'options' => ['placeholder' => '-- Pilih Kategori --'],
                        'pluginOptions' => ['allowClear' => true],
                    ]) ?>
                    <div class="col-md-offset-2 col-md-9">
                        <?= Html::button('<i class="fas fa-plus"></i> Tambah Kategori', [
                            'class' => 'btn btn-sm btn-primary openModal',
                            'value' => \yii\helpers\Url::to(['/kategori-berita/create']),
                            'data-url' => \yii\helpers\Url::to(['/kategori-berita/create']),
                            'data-title' => 'Tambah Kategori'
                        ]) ?>
                    </div>
                </div>

                <?= $form->field($model, 'judul')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'isi')->widget(Redactor::class, [
                    'clientOptions' => [
                        'lang' => 'id',
                        'minHeight' => 300,
                        'plugins' => ['clips', 'fontcolor', 'imagemanager'],
                        'focus' => false,
                        'initCallback' => new \yii\web\JsExpression("function() {
                            var editor = this;
                            try { editor.selection.remove(); } catch (e) {}
                        }")
                    ]
                ]) ?>
            </div>

            <!-- Kolom Kanan (4) -->
            <div class="col-md-4">
                <div class="card border shadow-sm mb-3">
                    <div class="card-header bg-light">
                        <strong>Pengaturan Berita</strong>
                    </div>
                    <div class="card-body">
                        <?= $form->field($model, 'highlight')->textInput(['maxlength' => true]) ?>

                        <?= $form->field($model, 'meta_keywords')->textInput(['maxlength' => true])
                            ->hint('Pisahkan dengan koma') ?>

                        <?= $form->field($model, 'status')->dropDownList([
                            'draft' => 'Draft',
                            'published' => 'Publish',
                            'archived' => 'Arsip'
                        ], ['prompt' => '-- Pilih Status --']) ?>

                        <?= $form->field($model, 'tanggal_publish')->widget(DateTimePicker::class, [
                            'options' => ['placeholder' => 'Pilih waktu...'],
                            'pluginOptions' => [
                                'autoclose' => true,
                                'format' => 'yyyy-mm-dd hh:ii:ss',
                                'todayHighlight' => true
                            ]
                        ]) ?>

                        <?= $form->field($model, 'tagItems')->widget(Select2::class, [
                            'data' => ArrayHelper::map($listTag, 'id', 'nama'),
                            'options' => ['placeholder' => 'Pilih tag...', 'multiple' => true],
                            'pluginOptions' => [
                                'allowClear' => true,
                                'tags' => true,
                                'tokenSeparators' => [','],
                                'maximumInputLength' => 250,
                            ],
                        ])->label('Tag Berita') ?>
                        <?= Html::submitButton(
                            $model->isNewRecord ? '<i class="fas fa-save"></i> Simpan' : '<i class="fas fa-edit"></i> Perbarui',
                            ['class' => 'btn btn-success']
                        ) ?>

                        <?= Html::a('<i class="fas fa-times"></i> Batal', ['index'], ['class' => 'btn btn-secondary']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-footer text-right">
    </div>

    <?php ActiveForm::end(); ?>
</div>
