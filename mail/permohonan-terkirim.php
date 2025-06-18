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

<p>
    <?= Html::a(
        '🔍 Cek Status Permohonan',
        'https://webppid.semarangkab.go.id/cek-status-permohonan',
        [
            'style' => '
                display: inline-block;
                padding: 10px 20px;
                background-color: #007BFF;
                color: #fff;
                text-decoration: none;
                border-radius: 5px;
                font-weight: bold;
            ',
            'target' => '_blank'
        ]
    ) ?>
</p>

<p>
    Kami akan segera memverifikasi dan menindaklanjuti permohonan Anda sesuai ketentuan yang berlaku.
</p>

<p>
    Hormat kami,<br>
    Tim PPID Kab. Semarang
</p>
