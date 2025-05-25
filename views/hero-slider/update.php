<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\HeroSlider $model */

$this->title = 'Update Hero Slider: ' . $model->judul;
$this->params['breadcrumbs'][] = ['label' => 'Hero Slider', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->judul, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="hero-slider-update">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
