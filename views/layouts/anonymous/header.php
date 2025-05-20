<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>
<header role="banner">
        <div class="logo" style="margin-left: 3%;">
            <?= Html::a(
                Html::img('@web/img/ppid_semarang.png', [
                    'alt' => 'Logo PPID Kabupaten Semarang',
                    'style' => 'height: 60px;' // ubah sesuai kebutuhan
                ]),
                Yii::$app->homeUrl
            ) ?>
        </div>

        <nav role="navigation" aria-label="Navigasi utama">
            <button id="menu-toggle" aria-label="Toggle Menu">☰</button>
            <ul id="main-menu">
                <li><?= Html::a('Beranda', Url::to(['/site/index']), ['data-lang-id' => 'nav-home']) ?></li>

                <li>
                    <?= Html::a('Profil', '#', ['class' => 'has-submenu', 'data-lang-id' => 'nav-profile']) ?>
                    <ul>
                        <li>
                            <?= Html::a('Pemerintah Kabupaten Semarang', '#') ?>
                            <ul>
                                <li><?= Html::a('Visi & Misi', Url::to(['/profil/visi-misi'])) ?></li>
                                <li><?= Html::a('Sejarah', Url::to(['/profil/sejarah'])) ?></li>
                                <li><?= Html::a('Lambang Daerah', Url::to(['/profil/lambang-daerah'])) ?></li>
                                <li><?= Html::a('Profil Pimpinan', Url::to(['/profil/pimpinan'])) ?></li>
                                <li><?= Html::a('Daftar OPD', Url::to(['/opd/index'])) ?></li>
                            </ul>
                        </li>
                        <li>
                            <?= Html::a('PPID Pemkab Semarang', '#') ?>
                            <ul>
                                <li><?= Html::a('Profil PPID', Url::to(['/ppid/profil'])) ?></li>
                                <li><?= Html::a('Visi & Misi', Url::to(['/ppid/visi-misi'])) ?></li>
                                <li><?= Html::a('Tugas & Fungsi', Url::to(['/ppid/tugas-fungsi'])) ?></li>
                                <li><?= Html::a('Dasar Hukum PPID', Url::to(['/ppid/hukum'])) ?></li>
                                <li><?= Html::a('Struktur Organisasi', Url::to(['/ppid/struktur'])) ?></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li><?= Html::a('Informasi Publik', Url::to(['/informasi/index']), ['data-lang-id' => 'nav-info']) ?></li>
                <li><?= Html::a('Standar Layanan', Url::to(['/standar/index']), ['data-lang-id' => 'nav-services']) ?></li>
                <li><?= Html::a('Berita', Url::to(['/berita/index']), ['data-lang-id' => 'nav-news']) ?></li>
                <li><?= Html::a('Laporan', Url::to(['/laporan/index']), ['data-lang-id' => 'nav-report']) ?></li>
                <li><?= Html::a('Galeri', Url::to(['/galeri/index']), ['data-lang-id' => 'nav-gallery']) ?></li>
                <li><?= Html::a('Kontak', Url::to(['/site/contact']), ['data-lang-id' => 'nav-contact']) ?></li>
            </ul>
        </nav>

        <div class="language-toggle" role="region" aria-label="Pilih bahasa" style="margin-right: 10%;">
            <button onclick="changeLanguage('id')" aria-label="Bahasa Indonesia">ID</button>
            <button onclick="changeLanguage('en')" aria-label="English">EN</button>
        </div>
</header>