<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\SopPpid $model */

$this->title = 'Update Regulasi PPID: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Regulasi PPIDs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="sop-ppid-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
