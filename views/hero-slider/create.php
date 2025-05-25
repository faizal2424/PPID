<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\HeroSlider $model */

$this->title = 'Tambah Hero Slider';
$this->params['breadcrumbs'][] = ['label' => 'Hero Slider', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hero-slider-create">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
