<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DaftarInformasiPublik $model */

$this->title = Yii::t('app', 'Create Daftar Informasi Publik');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Daftar Informasi Publiks'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="daftar-informasi-publik-create">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
