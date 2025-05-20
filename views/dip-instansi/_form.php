<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\depdrop\DepDrop;
use kartik\select2\Select2;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\date\DatePicker;

/** @var yii\web\View $this */
/** @var app\models\InformasiPublikInstansi $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="informasi-publik-instansi-form">

<?php $form = ActiveForm::begin(['id' => 'dip-instansi-form','options' => ['enctype' => 'multipart/form-data']]); ?>
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><?= Yii::t('app', 'Form Input Informasi Publik Instansi') ?></h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Kategori Utama -->
                        <?= $form->field($model, 'kategori_id')->widget(Select2::class, [
                            'data' => ArrayHelper::map(
                                \app\models\KategoriInformasi::find()->where(['parent_id' => 0])->all(),
                                'id', 'nama'
                            ),
                            'options' => [
                                'placeholder' => 'Pilih Kategori Utama',
                                'id' => 'kategori-id',
                            ],
                            'pluginOptions' => ['allowClear' => true],
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <!-- Sub Kategori -->
                        <?= $form->field($model, 'sub_kategori_id')->widget(DepDrop::class, [
                            'type' => DepDrop::TYPE_SELECT2,
                            'options' => ['id' => 'sub-kategori-id'],
                            'pluginOptions' => [
                                'depends' => ['kategori-id'],
                                'placeholder' => 'Pilih Sub Kategori...',
                                'url' => Url::to(['/kategori-informasi/subkategori']),
                                'initialize' => true, // penting saat update
                                'params' => ['sub-kategori-id'], // agar bisa load default value
                            ],
                        ]) ?>
                    </div>
                </div>
                <hr />
                <!-- inputan dinamis form -->
                <div class="row">
                    <div class="col-md-4">
                        <?= $form->field($model, 'judul')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'isi_informasi')->textarea(['rows' => 6]) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'pejabat_menguasai')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'penanggung_jawab')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'waktu_pembuatan')->widget(DatePicker::class, [
                            'type' => DatePicker::TYPE_COMPONENT_APPEND,
                            'options' => ['placeholder' => 'Pilih Tahun...'],
                            'pluginOptions' => [
                                'autoclose' => true,
                                'format' => 'yyyy',
                                'minViewMode' => 2, // hanya tampilkan tahun
                            ],
                        ]) ?>
                    </div>
                    <div class="col-md-4">
                        <?php 
                        // Flatten the options (no nesting)
                        $checkboxItems = [
                            'Hard' => 'Hard',
                            'Soft ( File PDF )' => 'Soft - File PDF',
                            'Soft ( File ZIP )' => 'Soft - File ZIP',
                        ];

                        // Ambil nilai default saat update
                        $selected = $model->isNewRecord ? [] : explode(',', $model->bentuk_informasi);

                        echo $form->field($model, 'bentuk_informasi')->checkboxList($checkboxItems, [
                            'item' => function($index, $label, $name, $checked, $value) {
                                // If $label is an array (nested group), use the key as the label
                                $labelText = is_array($label) ? $value : $label;
                                return '<div class="checkbox">' .
                                    Html::checkbox($name, $checked, ['value' => $value, 'label' => Html::encode($labelText)]) .
                                    '</div>';
                            },
                            'value' => $selected,
                        ]);
                        ?>
                        <?= $form->field($model, 'waktu_penyimpanan')->textInput(['maxlength' => true]) ?>
                        <?php 
                        $model->jenis_media =  ($model->isNewRecord) ? [] : explode(',', $model->jenis_media);  
                        ?>
                        <?= $form->field($model, 'jenis_media')->widget(Select2::class, [
                            'options' => [
                                'placeholder' => 'Tambahkan media...',
                                'multiple' => true
                            ],
                            'pluginOptions' => [
                                'tags' => true,
                                'tokenSeparators' => [','],
                                'maximumInputLength' => 250,
                            ],
                        ]); ?>

                    </div>
                </div>
                <!-- end of inputas dinamis -->
            </div>
            <div class="card-footer">
                <div class="form-group">
                    <?= Html::submitButton('<i class="fas fa-save"></i> ' . Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
                    <?= Html::a('<i class="fas fa-arrow-left"></i> Kembali', ['index'], ['class' => 'btn btn-secondary float-right ml-2']) ?>
                </div>
            </div>

        </div>
    <?php ActiveForm::end(); ?>

</div>
