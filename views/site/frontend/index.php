<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>

<main>
    <!-- HERO SECTION -->
    <section class="hero" role="region" aria-label="Informasi utama">
        <div class="slider">
            <div class="slides">
                <div class="slide">
                    <?= Html::img(Url::to('@web/img/slider/slider1.png'), ['alt' => 'Slider Image 1']) ?>
                </div>
            </div>
            <div class="slider-dots"></div>
        </div>
    </section>

    <!-- LAYANAN PPID -->
    <section class="layanan">
        <h2>Layanan PPID Kabupaten Semarang</h2>
        <div class="layanan-items">
            <?= Html::a(
                Html::img('@web/img/website/checklist.png', ['alt' => 'DIP OPD']) . '<p>Daftar Infomasi Publik PPID Perangkat Daerah</p>',
                '#',
                ['class' => 'layanan-item']
            ) ?>
            <?= Html::a(
                Html::img('@web/img/website/search.png', ['alt' => 'Status Permohonan']) . '<p>Cek Status Permohonan Informasi</p>',
                '#',
                ['class' => 'layanan-item']
            ) ?>
            <?= Html::a(
                Html::img('@web/img/website/health-check.png', ['alt' => 'Status Keberatan']) . '<p>Cek Status Pengajuan Keberatan Informasi Publik</p>',
                '#',
                ['class' => 'layanan-item']
            ) ?>
            <?= Html::a(
                Html::img('@web/img/website/order-tracking.png', ['alt' => 'Status Layanan']) . '<p>Status Layanan Informasi Publik</p>',
                '#',
                ['class' => 'layanan-item']
            ) ?>
            <?= Html::a(
                Html::img('@web/img/website/web-apps.png', ['alt' => 'Kanal Pengaduan']) . '<p>Kanal Pengaduan Resmi</p>',
                '#',
                ['class' => 'layanan-item']
            ) ?>
        </div>
    </section>

    <!-- SATU DATA -->
    <section class="satu-data">
        <h2>Satu Data Kabupaten Semarang</h2>
        <div class="satu-data-items">
            <?= Html::a(
                Html::img('@web/img/website/satu-peta.png', ['alt' => 'Satu Peta']) . '<p>Satu Peta</p>',
                'https://data.semarangkab.go.id/satupeta/petadua',
                ['class' => 'satu-data-item', 'target' => '_blank']
            ) ?>
            <?= Html::a(
                Html::img('@web/img/website/geo-portal.png', ['alt' => 'Geoportal']) . '<p>Geoportal</p>',
                'http://gis.semarangkab.go.id/',
                ['class' => 'satu-data-item', 'target' => '_blank']
            ) ?>
            <?= Html::a(
                Html::img('@web/img/website/statistik-sektoral.png', ['alt' => 'Statistik Sektoral']) . '<p>Statistik Sektoral</p>',
                'https://statistikkominfo.semarangkab.go.id/',
                ['class' => 'satu-data-item', 'target' => '_blank']
            ) ?>
            <?= Html::a(
                Html::img('@web/img/website/bps.png', ['alt' => 'BPS']) . '<p>BPS</p>',
                'https://data.semarangkab.go.id/bps',
                ['class' => 'satu-data-item', 'target' => '_blank']
            ) ?>
        </div>
    </section>

    <!-- BERITA -->
    <section class="berita">
        <div class="berita-kab-list">
            <h2>BERITA PEMKAB SEMARANG</h2>
            <div class="berita-kab-items">
                <script type="text/javascript" src="//gpr.acehprov.go.id/gpr-aceh.js"></script>
                <div id="widget-gpr-aceh"></div>
            </div>
        </div>
        <div class="berita-ppid-list">
            <h2>BERITA PPID KABUPATEN SEMARANG</h2>
            <div class="berita-ppid-items">
                <script type="text/javascript" src="https://widget.kominfo.go.id/gpr-widget-kominfo.min.js"></script>
                <div id="gpr-kominfo-widget-container"></div>
            </div>
        </div>
    </section>

    <!-- WEBSITE TERKAIT DAN GALERI -->
    <section class="region-gallery">
        <div class="region-list">
            <h2>WEBSITE TERKAIT</h2>
            <div class="region-items">
                <?= Html::a(
                    Html::img('@web/img/logo_kab_semarang_trans.png', ['alt' => 'Logo Pemkab']),
                    'https://main.semarangkab.go.id/',
                    ['target' => '_blank', 'class' => 'region-item']
                ) ?>
                <?= Html::a(
                    Html::img('@web/img/website/logo-kominfo.png', ['alt' => 'Logo Kominfo']),
                    'https://diskominfo.semarangkab.go.id/',
                    ['target' => '_blank', 'class' => 'region-item']
                ) ?>
                <?= Html::a(
                    Html::img('@web/img/website/satu_data.png', ['alt' => 'Logo Satu data']),
                    'https://data.semarangkab.go.id/',
                    ['target' => '_blank', 'class' => 'region-item']
                ) ?>
                <?= Html::a(
                    Html::img('@web/img/website/jdih.png', ['alt' => 'Logo JDIH']),
                    'https://jdih.semarangkab.go.id/',
                    ['target' => '_blank', 'class' => 'region-item']
                ) ?>
            </div>
        </div>

        <div class="gallery-list">
            <h2>GALERI</h2>
            <div class="gallery-items">
                <div class="gallery-item">
                    <?= Html::img('@web/img/website/gallery1.png', ['alt' => 'Podcast SIP']) ?>
                    <p>Podcast Pemkab Semarang</p>
                </div>
                <div class="gallery-item">
                    <?= Html::img('@web/img/website/gallery2.png', ['alt' => 'Video Informasi']) ?>
                    <p>Video Informasi Publik</p>
                </div>
                <div class="gallery-item">
                    <?= Html::img('@web/img/website/gallery3.png', ['alt' => 'Kegiatan']) ?>
                    <p>Kegiatan Pemkab</p>
                </div>
                <div class="gallery-item">
                    <?= Html::img('@web/img/website/gallery4.png', ['alt' => 'Pelayanan']) ?>
                    <p>Layanan Publik</p>
                </div>
            </div>
            <p class="see-all">( Lihat Semua )</p>
        </div>
    </section>
</main>
