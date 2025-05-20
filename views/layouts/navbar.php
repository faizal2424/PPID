<?php

use yii\helpers\Html;

?>
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <!-- <li class="nav-item">
            <a class="nav-link" >
                PIC PPID Dinas Komunikasi dan Informatika | Mitha
            </a>
        </li> -->
    </ul>

    <!-- SEARCH FORM -->
    <!-- <form class="form-inline ml-3">
        <div class="input-group input-group-sm">
            <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
            <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </form> -->

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        
        <!-- Notifications Dropdown Menu -->
    <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
            <i class="far fa-bell"></i>
            <span class="badge badge-warning navbar-badge">10</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <span class="dropdown-header">10 Notifikasi Baru</span>
            <div class="dropdown-divider"></div>
            
            <!-- Notifikasi Permintaan Baru -->
            <a href="#" class="dropdown-item">
                <i class="fas fa-file-alt mr-2"></i> 5 permintaan informasi publik baru
                <span class="float-right text-muted text-sm">5 menit yang lalu</span>
            </a>
            <div class="dropdown-divider"></div>
            
            <!-- Notifikasi Dokumen Baru -->
            <a href="#" class="dropdown-item">
                <i class="fas fa-file mr-2"></i> 3 dokumen baru diunggah
                <span class="float-right text-muted text-sm">1 jam yang lalu</span>
            </a>
            <div class="dropdown-divider"></div>
            
            <!-- Notifikasi Permintaan Akses Pengguna -->
            <a href="#" class="dropdown-item">
                <i class="fas fa-users mr-2"></i> 2 permintaan akses pengguna baru
                <span class="float-right text-muted text-sm">3 jam yang lalu</span>
            </a>
            <div class="dropdown-divider"></div>
            
            <!-- Notifikasi Laporan -->
            <a href="#" class="dropdown-item">
                <i class="fas fa-chart-line mr-2"></i> 1 laporan baru dihasilkan
                <span class="float-right text-muted text-sm">5 jam yang lalu</span>
            </a>
            <div class="dropdown-divider"></div>
            
            <!-- Notifikasi Tindak Lanjut -->
            <a href="#" class="dropdown-item">
                <i class="fas fa-exclamation-triangle mr-2"></i> Tindak lanjut untuk 3 permintaan
                <span class="float-right text-muted text-sm">1 hari yang lalu</span>
            </a>
            <div class="dropdown-divider"></div>
            
            <!-- Footer Link -->
            <a href="#" class="dropdown-item dropdown-footer">Lihat Semua Notifikasi</a>
        </div>
    </li>

        <li class="nav-item">
            <?= Html::a('<i class="fas fa-sign-out-alt"></i>', ['/site/logout'], ['data-method' => 'post', 'class' => 'nav-link', 'title' => 'Keluar']) ?>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <!-- <li class="nav-item">
            <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
                <i class="fas fa-th-large"></i>
            </a>
        </li> -->
    </ul>
</nav>
<!-- /.navbar -->