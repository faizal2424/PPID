<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\LaporanPpid $model */

$this->title = 'Create Laporan PPID / Survei';
$this->params['breadcrumbs'][] = ['label' => 'Laporan PPID / Survei', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="laporan-ppid-create">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
