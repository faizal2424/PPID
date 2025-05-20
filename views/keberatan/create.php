<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\KeberatanInformasi $model */

$this->title = Yii::t('app', 'Create Keberatan Informasi');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Keberatan Informasis'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="keberatan-informasi-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
