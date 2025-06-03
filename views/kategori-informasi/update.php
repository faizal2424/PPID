<?php

/** @var yii\web\View $this */
/** @var app\models\KategoriInformasi $model */

$this->title = 'Update Kategori: ' . $model->nama;
?>

<div class="kategori-informasi-update">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
