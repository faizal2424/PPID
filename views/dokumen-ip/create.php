<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DokumenInformasiPublik $model */

$this->title = 'Create Dokumen Informasi Publik';
$this->params['breadcrumbs'][] = ['label' => 'Dokumen Informasi Publik', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="dokumen-informasi-publik-create">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
