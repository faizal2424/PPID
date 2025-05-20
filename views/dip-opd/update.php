<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\DaftarInformasiPublik $model */

$this->title = Yii::t('app', 'Update Daftar Informasi Publik: {name}', [
    'name' => $model->id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Daftar Informasi Publiks'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="daftar-informasi-publik-update">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
