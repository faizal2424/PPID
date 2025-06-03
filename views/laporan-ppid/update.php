<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\LaporanPpid $model */

$this->title = 'Update Laporan PPID / Survei: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Laporan PPID', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="laporan-ppid-update">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
