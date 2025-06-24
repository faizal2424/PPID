<?php
use yii\helpers\Html;

/** @var string $namaPemohon */
/** @var string $kodePermohonan */
/** @var string $tautanUpdate */
/** @var string|null $alasan */
/** @var bool $butuhKtp */
/** @var bool $butuhFormulir */
?>

<p>Yth. <?= Html::encode($namaPemohon) ?>,</p>

<p>Terima kasih telah mengajukan permohonan informasi dengan kode: <strong><?= Html::encode($kodePermohonan) ?></strong>.</p>

<p>Namun, dokumen Anda belum lengkap. Mohon untuk melengkapi dokumen berikut:</p>

<ul>
    <?php if ($butuhKtp): ?>
        <li>Scan KTP</li>
    <?php endif; ?>
    
    <?php if ($butuhFormulir): ?>
        <li>Formulir Permohonan Informasi</li>
    <?php endif; ?>
</ul>

<?php if (!empty($alasan)): ?>
    <p><strong>Catatan Perbaikan:</strong></p>
    <blockquote style="border-left: 4px solid #ccc; padding-left: 10px;">
        <?= nl2br(Html::encode($alasan)) ?>
    </blockquote>
<?php endif; ?>

<p>Silakan klik tautan berikut untuk memperbarui dokumen Anda:</p>

<!-- Tombol Cek Status Ditengah -->
<div style="text-align: center; margin: 20px 0;">
    <?= Html::a(
        '🔍 Perbarui Kelengkapan Dokumen',
        $tautanUpdate,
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

<p>Mohon lakukan perbaikan sesegera mungkin agar permohonan Anda dapat segera diproses.</p>
