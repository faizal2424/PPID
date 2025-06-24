<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;

AppAsset::register($this);
\hail812\adminlte3\assets\PluginAsset::register($this)->add(['sweetalert2', 'toastr']);
\hail812\adminlte3\assets\PluginAsset::register($this)->add(['fontawesome', 'icheck-bootstrap']);
$this->beginPage();
$flashScript = '';
$session = Yii::$app->session;

if ($session->hasFlash('success')) {
    $message = $session->getFlash('success');
    $flashScript = "Swal.fire('Berhasil !', '$message', 'success');";
} elseif ($session->hasFlash('info')) {
    $message = $session->getFlash('info');
    $flashScript = "Swal.fire('Info !', '$message', 'info');";
} elseif ($session->hasFlash('delete')) {
    $message = $session->getFlash('delete');
    $flashScript = "Swal.fire('Dihapus !', '$message', 'warning');";
}

if ($flashScript) {
    $this->registerJs($flashScript);
}
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?> | PPID Kab. Semarang</title>
    <?php $this->head() ?>
</head>
<body class="hold-transition layout-top-nav">
<?php $this->beginBody() ?>

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand-md navbar-light navbar-white shadow-sm">
        <div class="container">
            <a href="<?= Url::to(['/site/index']) ?>" class="navbar-brand">
                <img src="<?= Url::to('@web/img/ppid_semarang_biru.png') ?>" alt="PPID Logo" class="brand-image" style="height:30px;">
                <!-- <span class="brand-text font-weight-light ml-2">PPID Kab. Semarang</span> -->
            </a>
        </div>
    </nav>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper bg-light">
        <div class="content pt-4">
            <div class="container">

                <?= $content ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="main-footer text-center small py-3">
        <strong>© <?= date('Y') ?> PPID Kabupaten Semarang</strong>. All rights reserved.
    </footer>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage(); ?>
