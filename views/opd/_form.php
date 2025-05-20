<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Opd $model */
/** @var yii\widgets\ActiveForm $form */
?>
<div class="opd-form">
<?php $form = ActiveForm::begin(['id' => 'opd-form']); ?>
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><?= Yii::t('app', 'Form Input Perangkat Daerah') ?></h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'jenis')->dropDownList([ 'SEKRETARIAT' => 'SEKRETARIAT', 'BADAN' => 'BADAN', 'DINAS' => 'DINAS', 'RSUD' => 'RSUD', 'SATPOL' => 'SATPOL', 'UNIT LAYANAN' => 'UNIT LAYANAN', 'KECAMATAN' => 'KECAMATAN', ], ['prompt' => '== Pilih Jenis OPD ==']) ?>

                        <?= $form->field($model, 'nama_opd')->textInput(['maxlength' => true]) ?>

                        <?= $form->field($model, 'alamat')->textarea(['rows' => 6]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'phone')->textInput([
                            'maxlength' => 13,
                            'pattern' => '0[0-9]{9,12}',
                            'title' => Yii::t('app', 'Nomor telepon harus diawali dengan 0 dan hanya berisi angka (10-13 digit).'),
                            'type' => 'tel',
                            'inputmode' => 'numeric'
                        ]) ?>
                        
                        <?= $form->field($model, 'nomor_wa')->textInput([
                            'maxlength' => 13,
                            'pattern' => '0[0-9]{9,12}',
                            'title' => Yii::t('app', 'Nomor Whatsapp harus diawali dengan 0 dan hanya berisi angka (10-13 digit).'),
                            'type' => 'tel',
                            'inputmode' => 'numeric'
                        ]) ?>

                        <?= $form->field($model, 'email')->textInput([
                            'maxlength' => true,
                            'type' => 'email',
                            'pattern' => '[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}',
                            'title' => Yii::t('app', 'Enter a valid email address (e.g., name@domain.com).')
                        ]) ?>

                        <?= $form->field($model, 'website')->textInput([
                            'maxlength' => true,
                            'pattern' => 'https?://.+',
                            'title' => Yii::t('app', 'Masukkan URL yang valid (contoh: http://www.example.com)')
                        ]) ?>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="form-group">
                    <?= Html::submitButton('<i class="fas fa-save"></i> ' . Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
                </div>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
  
    <?php
    $this->registerJs(<<<JS
        $('#opd-form input[name="Opd[phone]"]').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value && this.value[0] !== '0') {
                this.value = '0' + this.value.slice(1);
            }
        });
        $('#opd-form input[name="Opd[nomor_wa]"]').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value && this.value[0] !== '0') {
                this.value = '0' + this.value.slice(1);
            }
        });
    JS
    );
    ?>

</div>
