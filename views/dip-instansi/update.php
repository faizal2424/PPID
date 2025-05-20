<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\InformasiPublikInstansi $model */

$this->title = Yii::t('app', 'Update Informasi Publik Instansi: {name}', [
    'name' => $model->id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Informasi Publik Instansi'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->judul, 'url' => ['view', 'uuid' => $model->uuid]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="informasi-publik-instansi-update">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
