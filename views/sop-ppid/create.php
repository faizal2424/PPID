<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\SopPpid $model */

$this->title = 'Create Regulasi PPID';
$this->params['breadcrumbs'][] = ['label' => 'Regulasi PPIDs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sop-ppid-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
