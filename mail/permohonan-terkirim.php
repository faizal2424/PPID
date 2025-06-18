<?php
use yii\helpers\Html;

/** @var string $nama */
/** @var string $kodePermohonan */
/** @var string $tanggalPermohonan */
?>

<p>Yth. <?= Html::encode($nama) ?>,</p>

<p>
    Permohonan informasi publik Anda telah kami terima dengan rincian sebagai berikut:
</p>

<ul>
    <li><strong>Kode Permohonan:</strong> <?= Html::encode($kodePermohonan) ?></li>
    <li><strong>Tanggal Permohonan:</strong> <?= Html::encode($tanggalPermohonan) ?></li>
</ul>

<p>
    Kode permohonan tersebut dapat Anda gunakan untuk memantau status permohonan melalui sistem PPID Kabupaten Semarang.
</p>

<!-- Tombol Cek Status Ditengah -->
<div style="text-align: center; margin: 20px 0;">
    <?= Html::a(
        '🔍 Cek Status Permohonan',
        'https://webppid.semarangkab.go.id/cek-status-permohonan',
        [
            'style' => '
                display: inline-block;
                padding: 12px 24px;
                background-color: #007BFF;
                color: #fff;
                text-decoration: none;
                border-radius: 6px;
                font-weight: bold;
                font-size: 14px;
            ',
            'target' => '_blank'
        ]
    ) ?>
</div>

<p>
    Kami akan segera memverifikasi dan menindaklanjuti permohonan Anda sesuai ketentuan yang berlaku.
</p>
