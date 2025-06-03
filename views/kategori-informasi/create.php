<?php

/** @var yii\web\View $this */
/** @var app\models\KategoriInformasi $model */

$this->title = 'Tambah Kategori Informasi';
?>

<div class="kategori-informasi-create">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
