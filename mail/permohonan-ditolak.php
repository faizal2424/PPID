<?php
use yii\helpers\Html;

/** @var string $nama */
/** @var string $kodePermohonan */
/** @var string $alasan */

?>

<p>Yth. <?= Html::encode($nama) ?>,</p>

<p>
    Permohonan informasi publik Anda dengan kode <strong><?= Html::encode($kodePermohonan) ?></strong> telah <strong>ditolak</strong>.
</p>

<p>Alasan penolakan:</p>
<blockquote>
    <?= nl2br(Html::encode($alasan)) ?>
</blockquote>

<p>Silakan hubungi kami jika Anda membutuhkan klarifikasi lebih lanjut.</p>
