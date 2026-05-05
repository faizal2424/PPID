<?php
use app\helpers\PermohonanStatHelper;
use app\helpers\KeberatanStatHelper;
use app\models\search\KeberatanInformasi;
use yii\helpers\Url; 
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= Url::home() ?>" class="brand-link">
        <img src="/img/ppid_semarang.png" class="brand-text"  alt="PPID Kab. Semarang" style="width: 90%; ">
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-5">
            <?php
            echo \hail812\adminlte\widgets\Menu::widget([
                'items' => [
                    [
                        'label' => 'Beranda',
                        'icon' => 'fas fa-tachometer-alt', // dashboard/home
                        'url' => ['/'],
                        'active' => Yii::$app->controller->id == 'site' && Yii::$app->controller->action->id == 'index',
                    ],
                    [
                        'label' => 'Daftar OPD/Unit Kerja',
                        'icon' => 'fas fa-building', // ikon instansi/pemerintahan
                        'url' => ['/organisasi-perangkat-daerah'],
                        'active' => Yii::$app->controller->id == 'opd' && Yii::$app->controller->action->id == 'index',
                        'visible' => !Yii::$app->user->isGuest && Yii::$app->user->can('manajemen-opd'),
                    ],

                    // [
                    //     'label' => 'Daftar Sk PPID',
                    //     'icon' => 'calendar',
                    //     'url' => 'javascript:void(0)',
                    //     'options' => [
                    //         'onclick' => 'Swal.fire("Info", "Masih dalam pengembangan !", "info")'
                    //     ],
                    //     'visible' => !Yii::$app->user->isGuest && Yii::$app->user->can('manajemen-sk'),
                    // ],
                    
                   [
                        'label' => 'Layanan PPID',
                        'header' => true,
                        'visible' => Yii::$app->user->can("layanan-ppid") || Yii::$app->user->can('layanan-ppid-dinas'),
                    ],
                    [
                        'label' => 'Kategori Informasi',
                        'icon' => 'fas fa-tags', // menggambarkan instansi atau lembaga
                        'url' => ['/kategori-informasi'],
                        'active' => Yii::$app->controller->id == 'kategori-informasi',
                        'visible' => Yii::$app->user->can("layanan-ppid"),
                    ],
                    
                    [
                        'label' => 'DIP Instansi',
                        'icon' => 'fas fa-building', // menggambarkan instansi atau lembaga
                        'url' => ['/daftar-informasi-publik-instansi'],
                        'active' => Yii::$app->controller->id == 'dip-instansi',
                        'visible' => !Yii::$app->user->can("ppid-dinas"),
                    ],
                    [
                        'label' => 'DIP OPD',
                        'icon' => 'fas fa-sitemap', // menggambarkan organisasi/struktur
                        'url' => ['/daftar-informasi-publik-opd'],
                        'active' => Yii::$app->controller->id == 'dip-opd',
                        'visible' => Yii::$app->user->can("layanan-ppid") || Yii::$app->user->can('layanan-ppid-dinas'),
                    ],
                    [
                        'label' => 'Dokumen Informasi Publik',
                        'icon' => 'fas fa-folder-open', // ikon untuk dokumen terbuka
                        'url' => ['/dokumen-informasi-publik'],
                        'active' => Yii::$app->controller->id == 'dokumen-ip',
                        'visible' => Yii::$app->user->can("layanan-ppid"),
                    ],
                    [
                        'label' => 'Informasi Publik',
                        'icon' => 'fas fa-folder', // ikon untuk dokumen terbuka
                        'url' => ['/informasi-publik'],
                        'active' => Yii::$app->controller->id == 'informasi-publik',
                        'visible' => Yii::$app->user->can("layanan-ppid"),
                    ],
                    [
                        'label' => 'Permohonan',
                        'icon' => 'fas fa-file-alt', // ikon file dokumen permohonan
                        'url' => ['/permohonan-informasi'],
                        'badge' => '<span class="right badge badge-warning">' . PermohonanStatHelper::total(true) . '</span>',
                        'visible' => Yii::$app->user->can("layanan-ppid") || Yii::$app->user->can('layanan-ppid-dinas'),
                    ],
                    [
                        'label' => 'Keberatan',
                        'icon' => 'fas fa-comment-dots', // ikon percakapan/keberatan
                        'url' => ['/keberatan'],
                        'badge' => '<span class="right badge badge-warning">' . KeberatanStatHelper::total(true) . '</span>',
                        'visible' => Yii::$app->user->can("layanan-ppid") || Yii::$app->user->can('layanan-ppid-dinas'),
                    ],

                    [
                        'label' => 'Webpages',
                        'header' => true,
                        'visible' => Yii::$app->user->can("layanan-ppid") ,

                    ],
                    [
                        'label' => 'Regulasi PPID',
                        'icon' => 'fas fa-file-pdf', 
                        'url' => ['/sop-ppid'],
                        'active' => Yii::$app->controller->id == 'sop-ppid',
                        'visible' => Yii::$app->user->can("layanan-ppid"),
                    ],
                    [
                        'label' => 'Kategori Berita',
                        'icon' => 'fas fa-tags', // ikon untuk kategori/tag
                        'url' => ['/kategori-berita'],
                        'active' => Yii::$app->controller->id == 'kategori-berita',
                        'visible' => Yii::$app->user->can("manajemen-berita"),
                    ],
                    [
                        'label' => 'Berita',
                        'icon' => 'fas fa-newspaper', // ikon untuk berita
                        'url' => ['/berita'],
                        'active' => Yii::$app->controller->id == 'berita',
                        'visible' => Yii::$app->user->can("manajemen-berita"),
                    ],
                    [
                        'label' => 'Agenda Kegiatan',
                        'icon' => 'fas fa-calendar-alt', // ikon untuk agenda
                        'url' => ['/agenda-kegiatan'],
                        'active' => Yii::$app->controller->id == 'agenda-kegiatan',
                        'visible' => Yii::$app->user->can("manajemen-galeri"),
                    ],
                    [
                        'label' => 'Hero Slider',
                        'icon' => 'fas fa-images', // ikon untuk slider
                        'url' => ['/hero-slider'],
                        'active' => Yii::$app->controller->id == 'hero-slider',
                        'visible' => Yii::$app->user->can("manajemen-slider"),
                    ],

                   [
                        'label' => 'Laporan', 
                        'header' => true,
                        'visible' => Yii::$app->user->can("laporan-ppid"),
                    ],
                    [
                        'label' => 'Rekapitulasi PPID', 
                        'icon' => 'fas fa-chart-bar', // laporan rekap
                         'url' => ['/laporan-ppid'],
                        'active' => Yii::$app->controller->id == 'laporan-ppid',
                        'visible' => Yii::$app->user->can("laporan-ppid"),
                    ],
                    [
                        'label' => 'Analitik Cerdas', 
                        'icon' => 'fas fa-chart-bar', // laporan rekap
                         'url' => ['/chatbot-analytics'],
                        'active' => Yii::$app->controller->id == 'chatbot-analytics',
                        'visible' => Yii::$app->user->can("laporan-ppid"),
                    ],
                     [
                        'label' => 'Upload FAQ Cerdas', 
                        'icon' => 'fas fa-chart-bar', // laporan rekap
                         'url' => ['/chatbot-analytics'],
                        'active' => Yii::$app->controller->id == 'upload-faq-cerdas',
                        'visible' => Yii::$app->user->can("laporan-ppid"),
                    ],
                    // [
                    //     'label' => 'Rekapitulasi Petugas', 
                    //     'icon' => 'fas fa-user-check', // laporan petugas
                    //     'url' => 'javascript:void(0)',
                    //     'options' => [
                    //         'onclick' => 'Swal.fire("Info", "Masih dalam pengembangan !", "info")'
                    //     ],
                    //     'visible' => Yii::$app->user->can("laporan-ppid"),
                    // ],
                    // [
                    //     'label' => 'Report Permohonan OPD', 
                    //     'icon' => 'fas fa-file-contract', // laporan permohonan
                    //     'url' => 'javascript:void(0)',
                    //     'options' => [
                    //         'onclick' => 'Swal.fire("Info", "Masih dalam pengembangan !", "info")'
                    //     ],
                    //     'visible' => Yii::$app->user->can("laporan-ppid"),
                    // ],
                    [
                        'label' => 'Pengaturan',
                        'header' => true,
                    ],
                    [
                        'label' => 'User Manager',
                        'icon' => 'fas fa-users-cog', // manajemen user
                        'url' => ['/user/admin'],
                        'active' => Yii::$app->controller->id == 'admin' && Yii::$app->controller->action->id == 'index',
                        'visible' => Yii::$app->user->can("admin"),
                    ],
                    [
                        'label' => 'PIC Manager',
                        'icon' => 'fas fa-users-cog', // manajemen user
                        'url' => ['/pic-opd/list'],
                        'active' => Yii::$app->controller->id == 'admin' && Yii::$app->controller->action->id == 'index',
                        'visible' => Yii::$app->user->can("ppid-utama"),
                    ],
                    [
                        'label' => 'User Import',
                        'icon' => 'fas fa-file-import',// manajemen user
                        'url' => ['/user-import'],
                        'active' => Yii::$app->controller->id == 'user-import' && Yii::$app->controller->action->id == 'index',
                        'visible' => Yii::$app->user->can("admin"),
                    ],
                    [
                        'label' => 'Akun dan Password',
                        'icon' => 'fas fa-user-cog', // pengaturan akun
                        'url' => ['/user/settings/account'],
                        'active' => Yii::$app->controller->id == 'settings' && (Yii::$app->controller->action->id == 'profile' || Yii::$app->controller->action->id == 'account'),
                    ],
                    [
                        'label' => 'Tutorial',
                        'header' => true,
                    ],
                    [
                        'label' => 'Modul',
                        'icon' => 'fas fa-book-open', // modul/tutorial
                        'url' => 'javascript:void(0)',
                        'options' => [
                            'onclick' => 'Swal.fire("Info", "Masih dalam pengembangan !", "info")'
                        ]
                    ],


                    
                ],
            ]);
            ?>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>