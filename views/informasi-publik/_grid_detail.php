<?php
/** @var $model app\models\InformasiPublik */
use yii\helpers\Html;
use yii\helpers\Url;
    $urls = explode(',', $model->informasiDetail->url_eksternal);

?>

<div class="p-2">
    <strong>Deskripsi:</strong><br>
    <?= nl2br(Html::encode($model->deskripsi)) ?>

    <hr class="my-2">

    <?php if ($model->informasiDetail): ?>
        <strong>Tahun Penerbitan:</strong> <?= Html::encode($model->informasiDetail->tahun_penerbitan) ?><br>
        <strong>Bentuk Informasi:</strong> <?= Html::encode($model->informasiDetail->bentuk_informasi) ?><br>
        <strong>Jangka Waktu:</strong> <?= Html::encode($model->informasiDetail->jangka_waktu) ?><br>
        <strong>Jenis Media:</strong> <?= Html::encode($model->informasiDetail->jenis_media) ?><br>
        <strong>URL Eksternal:</strong><br>
        <?php
            foreach ($urls as $url) {
                $trimmed = trim($url);
                if (!empty($trimmed)) {
                    echo Html::a(Html::encode($trimmed), $trimmed, ['target' => '_blank']) . '<br>';
                }
            }
        ?>
    <?php else: ?>
        <em class="text-muted">Detail belum tersedia</em>
    <?php endif; ?>

    <?php if (!empty($model->files)): ?>
        <hr class="my-2">
        <strong>📎 File Pendukung:</strong>
        <ul class="mb-0">
            <?php foreach ($model->files as $file): ?>
                <li>
                   <a href="<?= Yii::getAlias('@web/' . $file->file_path) ?>" target="_blank" data-pjax="0">
                        📄 <?= Html::encode($file->nama_file) ?>
                    </a>

                </li>
            <?php endforeach; ?>

        </ul>
    <?php endif; ?>
</div>
