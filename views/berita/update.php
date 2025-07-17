<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Berita $model */
/** @var array $listKategori */
/** @var app\models\Tag[] $listTag */

$this->title = 'Ubah Beritanya: ' . $model->judul;
$this->params['breadcrumbs'][] = ['label' => 'Berita', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->uuid, 'url' => ['view', 'uuid' => $model->uuid]];
$this->params['breadcrumbs'][] = 'Ubah';
?>

<div class="berita-update">

    <!-- <h1><?= Html::encode($this->title) ?></h1> -->

    <?= $this->render('_form', compact('model', 'listKategori', 'listTag')) ?>

</div>
