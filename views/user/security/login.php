<?php

/*
 * This file is part of the 2amigos/yii2-usuario project.
 *
 * (c) 2amigOS! <http://2amigos.us/>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

use Da\User\Widget\ConnectWidget;
use yii\helpers\Html;

/**
 * @var yii\web\View            $this
 * @var \Da\User\Form\LoginForm $model
 * @var \Da\User\Module         $module
 */

?>

<div class="card">
    <div class="card-body login-card-body">
        <p class="login-box-msg">Silahkan masuk untuk melanjutkan</p>

        <?php $form = \yii\bootstrap4\ActiveForm::begin(['id' => 'login-form']) ?>

        <?= $form->field($model,'login', [
            'options' => ['class' => 'form-group has-feedback'],
            'inputTemplate' => '{input}<div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>',
            'template' => '{beginWrapper}{input}{error}{endWrapper}',
            'wrapperOptions' => ['class' => 'input-group mb-3']
        ])
            ->label(false)
            ->textInput(['placeholder' => $model->getAttributeLabel('username')]) ?>

        <?= $form->field($model, 'password', [
            'options' => ['class' => 'form-group has-feedback'],
            'inputTemplate' => '{input}<div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>',
            'template' => '{beginWrapper}{input}{error}{endWrapper}',
            'wrapperOptions' => ['class' => 'input-group mb-3']
        ])
            ->label(false)
            ->passwordInput(['placeholder' => $model->getAttributeLabel('password')]) ?>

        <div class="form-group text-center">
            <?= $form->field($model, 'captcha')->widget(\yii\captcha\Captcha::class, [
                'captchaAction' => ['/site/captcha'],
                'template' => '{image}<br>{input}',
                'options' => [
                    'placeholder' => 'Masukkan kode CAPTCHA di atas',
                    'class' => 'form-control text-center',
                    'style' => 'display: inline-block;',
                ],
                'imageOptions' => [
                    'style' => 'display: inline-block;',
                    'alt' => 'Captcha',
                ],
            ])->label(false) ?>
        </div>


        <div class="row">
            <div class="col-8">
                <?= $form->field($model, 'rememberMe')->checkbox([
                    'template' => '<div class="icheck-primary">{input}{label}</div>',
                    'labelOptions' => [
                        'class' => ''
                    ],
                    'uncheck' => null,
                ])->label('Ingat saya!') ?>
            </div>
            <div class="col-4">
                <?= Html::submitButton('<i class="fas fa-fingerprint mr-2"></i> Masuk', ['class' => 'btn btn-primary btn-block']) ?>
            </div>
        </div>

        <?php \yii\bootstrap4\ActiveForm::end(); ?>

        <div class="social-auth-links text-center mb-3">
            <p>- atau -</p>
            <a href="#" class="btn btn-block btn-danger">
                <i class="far fa-id-card mr-2"></i> Daftar Akun
            </a>
            <!-- <a href="#" class="btn btn-block btn-success">
                <i class="fab fa-google-plus mr-2"></i> Sign in using Google+
            </a> -->
        </div>
        <!-- /.social-auth-links -->
        <center>            
            <p class="mb-1">
                <a href="forgot-password.html">Lupa password ?</a>
            </p>
        </center>
    </div>
    <!-- /.login-card-body -->
</div>