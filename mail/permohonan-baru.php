<?php
use yii\helpers\Html;

/** @var string $nama */
/** @var string $nik */
/** @var string $email */
/** @var string $kodePermohonan */
/** @var string $tanggalPermohonan */

?>

<p>Yth. Admin PPID,</p>

<p>
    Telah masuk <strong>permohonan informasi publik baru</strong> dengan rincian sebagai berikut:
</p>

<ul>
    <li><strong>Nama Pemohon:</strong> <?= Html::encode($nama) ?></li>
    <li><strong>NIK:</strong> <?= Html::encode($nik) ?></li>
    <li><strong>Email:</strong> <?= Html::encode($email) ?></li>
    <li><strong>Kode Permohonan:</strong> <?= Html::encode($kodePermohonan) ?></li>
    <li><strong>Tanggal Permohonan:</strong> <?= Html::encode($tanggalPermohonan) ?></li>
</ul>

<p>
    Silakan lakukan verifikasi dan tindak lanjut melalui aplikasi PPID.
</p>

<p>
    Hormat kami,<br>
    Sistem PPID Kab. Semarang
</p>
