<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DokumenInformasiPublik $model */

$this->title = 'Update Dokumen Informasi Publik: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Dokumen Informasi Publik', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="dokumen-informasi-publik-update">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
