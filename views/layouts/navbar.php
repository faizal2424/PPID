<?php

use yii\helpers\Html;
use app\components\NotificationHelper;

// Atau ambil yang unread saja
$unreadCount = NotificationHelper::getUnreadCount();

// Notifikasi terbaru (misal di navbar)
$latest = NotificationHelper::getLatest();
?>
<style>
    .dropdown-menu-notif {
        max-width: 500px; /* batas maksimum agar tidak terlalu lebar */
        min-width: 300px; /* batas minimum */
        width: auto !important; /* agar tidak mengikuti default bootstrap */
        white-space: normal; /* biar teks panjang bisa turun ke bawah */
    }

    .dropdown-menu-notif .dropdown-item {
        white-space: normal; /* biar teks tidak terpotong satu baris */
    }
</style>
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
                <span id="notif-badge" class="badge badge-warning navbar-badge">0</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right dropdown-menu-notif">
                <span class="dropdown-header">0 Notifikasi Baru</span>
                <div class="dropdown-divider"></div>
                <div id="notif-list">
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-info-circle mr-2"></i> Tidak ada notifikasi
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="<?= \yii\helpers\Url::to(['/notification/index']) ?>" class="dropdown-item dropdown-footer">Lihat Semua Notifikasi</a>
                    <div class="dropdown-divider"></div>
                    <?= Html::a('Tandai Semua Dibaca', ['read-all'], [
                        'class' => "dropdown-item dropdown-footer",
                        'data-confirm' => 'Yakin ingin menandai semua notifikasi sebagai dibaca?',
                        'data-method' => 'post'
                    ]) ?>
                </div>
            </div>
        </li>

        <li class="nav-item">
            <?= Html::a('<i class="fas fa-sign-out-alt"></i>', ['/user/logout'], ['data-method' => 'post', 'class' => 'nav-link', 'title' => 'Keluar']) ?>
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
 <?php
$notifApiUrl = \yii\helpers\Url::to(['/notification/latest']);
$this->registerJs(<<<JS
    function loadNotification() {
        $.get('$notifApiUrl', function(data) {
            $('#notif-badge').text(data.unreadCount);
            $('.dropdown-header').text(data.unreadCount + ' Notifikasi Baru');
            $('#notif-list').html(data.html);
        });
    }

    $(document).ready(function() {
        loadNotification();
        setInterval(loadNotification, 5000);
    });
JS);
// ?>
