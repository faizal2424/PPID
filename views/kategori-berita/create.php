<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\KategoriBerita $model */

$this->title = 'Create Kategori Berita';
$this->params['breadcrumbs'][] = ['label' => 'Kategori Beritas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="kategori-berita-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
