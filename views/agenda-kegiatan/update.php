<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\AgendaKegiatan $model */

$this->title = 'Update Agenda Kegiatan: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Agenda Kegiatan', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->judul, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="agenda-kegiatan-update">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
