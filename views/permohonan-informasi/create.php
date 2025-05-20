<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PermohonanInformasi $model */

$this->title = Yii::t('app', 'Input Permohonan Informasi');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Permohonan Informasi'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="permohonan-informasi-create">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

