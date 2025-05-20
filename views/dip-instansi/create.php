<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\InformasiPublikInstansi $model */

$this->title = Yii::t('app', 'Tambah Informasi Publik');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Informasi Publik Instansi'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="informasi-publik-instansi-create">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
