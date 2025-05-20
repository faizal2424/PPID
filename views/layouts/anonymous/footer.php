<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>

<footer role="contentinfo" aria-label="Informasi footer">
    <div class="footer-partners">
        <?php
        $partnerLogos = [
            'https://main.semarangkab.go.id/wp-content/uploads/2021/01/kemendagri.png',
            'https://main.semarangkab.go.id/wp-content/uploads/2021/01/kemendagri.png',
            'https://main.semarangkab.go.id/wp-content/uploads/2021/01/kemendagri.png',
            'https://main.semarangkab.go.id/wp-content/uploads/2021/01/kemendagri.png',
            'https://main.semarangkab.go.id/wp-content/uploads/2021/01/kemendagri.png',
        ];
        foreach ($partnerLogos as $logo) {
            echo Html::img($logo, ['alt' => 'Logo Partner', 'style' => 'margin-right: 10px;']);
        }
        ?>
    </div>

    <div class="footer-content">
        <div class="footer-info" style="text-align: left;">
            <h3 data-lang-id="footer-title">PPID Pemkab Semarang</h3>
            <p data-lang-id="footer-address">
                Jl. Diponegoro Nomor 14, Ungaran, Kabupaten Semarang, Jawa Tengah 50511
            </p>
            <p data-lang-id="footer-contact">Telp: (024) 76901553</p>
            <p data-lang-id="footer-email">Email: 
                <?= Html::mailto('ppid@semarangkab.go.id') ?>
            </p>
        </div>

        <div class="footer-social">
            <p data-lang-id="footer-visitors">Kunjungan Bulan Ini: 49,746</p>
            <h4 data-lang-id="footer-social">Media Sosial</h4>
            <?= Html::a(Html::img('@web/img/icon/twitter.png', ['alt' => 'Ikon Twitter']), '#', ['aria-label' => 'Twitter']) ?>
            <?= Html::a(Html::img('@web/img/icon/instagram.png', ['alt' => 'Ikon Instagram']), '#', ['aria-label' => 'Instagram']) ?>
            <?= Html::a(Html::img('@web/img/icon/email.png', ['alt' => 'Ikon Email']), '#', ['aria-label' => 'Email']) ?>
        </div>
    </div>

    <div class="footer-copyright">
        <p data-lang-id="footer-copyright">
            © <?= date('Y') ?> Dinas Komunikasi, Informatika dan Statistik Kabupaten Semarang
        </p>
    </div>

    <!-- Play-to-Speech Widget -->
    <div id="speech-widget" role="region" aria-label="Pilihan Play-to-Speech">
        <button id="speech-toggle" aria-expanded="false" aria-label="Mainkan teks sebagai suara">
            &#x1F50A; Dengarkan
        </button>
        <div id="speech-controls" style="display: none;">
            <button onclick="startSpeech()">Mulai Semua</button>
            <button onclick="pauseSpeech()">Jeda</button>
            <button onclick="stopSpeech()">Hentikan</button>
            <select id="speech-voice" onchange="changeVoice()">
                <option value="">Pilih Suara</option>
            </select>
            <input type="range" id="speech-rate" min="0.5" max="2" step="0.1" value="1" onchange="changeRate()" aria-label="Kecepatan suara">
            <span>Kecepatan: <span id="rate-value">1</span>x</span>
        </div>
    </div>
</footer>
