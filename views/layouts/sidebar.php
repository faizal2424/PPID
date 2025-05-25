<?php
use app\helpers\PermohonanStatHelper;
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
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
                        'icon' => 'tachometer-alt', 
                        'url' => ['/'],
                        'active' => Yii::$app->controller->id == 'site' && Yii::$app->controller->action->id == 'index',
                    ],
                    [
                        'label' => 'Daftar OPD/Unit Kerja',
                        'icon' => 'building',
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
                        'label' => 'DIP Instansi', 
                        'icon' => 'edit', 
                        'url' => ['/daftar-informasi-publik-instansi'], 
                        'active' => Yii::$app->controller->id == 'dip-instansi' && Yii::$app->controller->action->id == 'index',
                        'visible' => Yii::$app->user->can("layanan-ppid"),
                    ],
                    [
                        'label' => 'DIP OPD', 
                        'icon' => 'edit', 
                        'url' => ['/daftar-informasi-publik-opd'], 
                        'active' => Yii::$app->controller->id == 'dip-opd' && Yii::$app->controller->action->id == 'index',
                        'visible' => Yii::$app->user->can("layanan-ppid") || Yii::$app->user->can('layanan-ppid-dinas'),
                    ],
                    [
                        'label' => 'Dokumen Informasi Publik', 
                        'icon' => 'folder', 
                        'url' => ['/dokumen-informasi-publik'],
                        'active' => Yii::$app->controller->id == 'dokumen-ip' && Yii::$app->controller->action->id == 'index',
                        'visible' => Yii::$app->user->can("layanan-ppid") || Yii::$app->user->can('layanan-ppid-dinas'),
                    ],
                    // [
                    //     'label' => 'Permohonan',
                    //     'icon' => 'file',
                    //     'badge' => '<span class="right badge badge-info">2</span>',
                    //     'visible' => Yii::$app->user->can("layanan-ppid") || Yii::$app->user->can('layanan-ppid-dinas'),
                    //     'items' => [
                    //         [
                    //             'label' => 'Proses',
                    //             'iconStyle' => 'far',
                    //             'iconClassAdded' => 'text-danger',
                    //             'badge' => '<span class="right badge badge-danger">1</span>',
                    //             'items' => [
                    //                 [
                    //                     'label' => 'Verifikasi',
                    //                     'url' => ['/permohonan-informasi', 'status_verifikasi' => 'Menunggu'],
                    //                     'iconClass' => 'nav-icon far fa-circle text-warning',
                    //                     'badge' => '<span class="right badge badge-warning">1</span>',
                    //                     'active' => Yii::$app->controller->id === 'permohonan-informasi'
                    //                         && Yii::$app->controller->action->id === 'index'
                    //                         && Yii::$app->request->get('status_verifikasi') === 'Menunggu',
                    //                 ],
                    //                 [
                    //                     'label' => 'Selesai',
                    //                     'url' => ['/permohonan-informasi', 'status_verifikasi' => 'Disetujui'],
                    //                     'iconStyle' => 'far',
                    //                     'iconClassAdded' => 'text-info',
                    //                     'active' => Yii::$app->controller->id === 'permohonan-informasi'
                    //                         && Yii::$app->controller->action->id === 'index'
                    //                         && Yii::$app->request->get('status_verifikasi') === 'Disetujui',
                    //                 ],
                    //             ],
                    //             'active' => Yii::$app->controller->id === 'permohonan-informasi'
                    //                 && Yii::$app->controller->action->id === 'index'
                    //                 && in_array(Yii::$app->request->get('status_verifikasi'), ['Menunggu', 'Disetujui']),
                    //         ],
                    //     ],
                    //     'active' => Yii::$app->controller->id === 'permohonan-informasi',
                    // ],
                    [
                        'label' => 'Permohonan', 
                        'icon' => 'file', 
                        'url' => ['/permohonan-informasi'],
                        'badge' => '<span class="right badge badge-warning">'. PermohonanStatHelper::totalByStatus('menunggu') . '</span>',
                        'visible' => Yii::$app->user->can("layanan-ppid") || Yii::$app->user->can('layanan-ppid-dinas'),
                    ],
                    [
                        'label' => 'Keberatan', 
                        'icon' => 'sticky-note', 
                        'url' => ['/keberatan'],
                        'badge' => '<span class="right badge badge-warning">76</span>',
                        'visible' => Yii::$app->user->can("layanan-ppid") || Yii::$app->user->can('layanan-ppid-dinas'),
                    ],
                    ['label' => 'Webpages', 'header' => true],
                    [
                        'label' => 'Kategori Berita',
                        'icon' => 'file-alt',
                        'url' => ['/kategori-berita'],
                        'active' => Yii::$app->controller->id == 'kategori-berita',
                        'visible' => Yii::$app->user->can("manajemen-berita"),
                    ],
                    [
                        'label' => 'Berita',
                        'icon' => 'file-alt',
                        'url' => ['/berita'],
                        'active' => Yii::$app->controller->id == 'berita',
                        'visible' => Yii::$app->user->can("manajemen-berita"),
                    ],
                    [
                        'label' => 'Agenda Kegiatan',
                        'icon' => 'file-alt',
                        'url' => ['/agenda-kegiatan'],
                        'active' => Yii::$app->controller->id == 'agenda-kegiatan',
                        'visible' => Yii::$app->user->can("manajemen-galeri"),
                    ],
                    [
                        'label' => 'Hero Slider',
                        'icon' => 'file-alt',
                        'url' => ['/hero-slider'],
                        'active' => Yii::$app->controller->id == 'hero-slider' ,
                        'visible' => Yii::$app->user->can("manajemen-slider"),
                    ],
                    [
                        'label' => 'Laporan', 
                        'header' => true,
                        'visible' => Yii::$app->user->can("laporan-ppid") || Yii::$app->user->can('laporan-ppid-dinas'),
                    ],
                    [
                        'label' => 'Rekapitulasi PPID', 
                        'icon' => 'file-alt', 
                        'url' => 'javascript:void(0)',
                        'options' => [
                            'onclick' => 'Swal.fire("Info", "Masih dalam pengembangan !", "info")'
                        ],
                        'visible' => Yii::$app->user->can("laporan-ppid") || Yii::$app->user->can('laporan-ppid-dinas'),
                    ],
                    [
                        'label' => 'Rekapitulasi Petugas', 
                        'icon' => 'file-alt', 
                        'url' => 'javascript:void(0)',
                            'options' => [
                                'onclick' => 'Swal.fire("Info", "Masih dalam pengembangan !", "info")'
                            ],
                        'visible' => Yii::$app->user->can("laporan-ppid"),
                    ],
                    [
                        'label' => 'Report Permohonan OPD', 
                        'icon' => 'file-alt', 
                        'url' => 'javascript:void(0)',
                            'options' => [
                                'onclick' => 'Swal.fire("Info", "Masih dalam pengembangan !", "info")'
                            ],
                        'visible' => Yii::$app->user->can("laporan-ppid") || Yii::$app->user->can('laporan-ppid-dinas'),
                    ],
                    [
                        'label' => 'Pengaturan',
                        'header' => true,
                        // 'visible' => Yii::$app->user->can("admin"),
                    ],
                    [
                        'label' => 'User Manager',
                        'icon' => 'file-alt',
                        'url' => ['/user/admin'],
                        'active' => Yii::$app->controller->id == 'admin' && Yii::$app->controller->action->id == 'index',
                        'visible' => Yii::$app->user->can("admin"),
                    ],
                    [
                        'label' => 'Akun dan Password',
                        'icon' => 'user-alt',
                        'url' => ['/user/settings/account'],
                        'active' => Yii::$app->controller->id == 'settings' && (Yii::$app->controller->action->id == 'profile' || Yii::$app->controller->action->id == 'account'),
                        // 'visible' => Yii::$app->user->can("admin"),
                    ],
                    // [
                    //     'label' => 'Admin',
                    //     'icon' => 'file-alt',
                    //     'url' => 'javascript:void(0)',
                    //     'options' => [
                    //         'onclick' => 'Swal.fire("Info", "Masih dalam pengembangan !", "info")'
                    //     ],
                    //     'visible' => Yii::$app->user->identity->role === 'admin',
                    // ],
                    
                    
                    ['label' => 'Tutorial', 'header' => true],
                    [
                        'label' => 'Modul',
                        'icon' => 'file-alt',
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