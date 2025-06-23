<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use app\assets\AppAsset;
use yii\bootstrap5\Modal;

AppAsset::register($this);
\hail812\adminlte3\assets\FontAwesomeAsset::register($this);
\hail812\adminlte3\assets\AdminLteAsset::register($this);
\hail812\adminlte3\assets\PluginAsset::register($this)->add(['sweetalert2', 'toastr']);
$this->registerCssFile('https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css');
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
$assetDir = Yii::$app->assetManager->getPublishedUrl('@vendor/almasaeed2010/adminlte/dist');


$publishedRes = Yii::$app->assetManager->publish('@vendor/hail812/yii2-adminlte3/src/web/js');
$this->registerJsFile($publishedRes[1].'/control_sidebar.js', ['depends' => '\hail812\adminlte3\assets\AdminLteAsset']);

$flashScript = '';
$session = Yii::$app->session;

if ($session->hasFlash('success')) {
    $message = $session->getFlash('success');
    $flashScript = "Swal.fire('Berhasil!', '$message', 'success');";
} elseif ($session->hasFlash('info')) {
    $message = $session->getFlash('info');
    $flashScript = "Swal.fire('Diperbarui!', '$message', 'info');";
} elseif ($session->hasFlash('delete')) {
    $message = $session->getFlash('delete');
    $flashScript = "Swal.fire('Dihapus!', '$message', 'warning');";
}

if ($flashScript) {
    $this->registerJs($flashScript);
}

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <!-- Add Favicon -->
    <link rel="icon" href="<?= Yii::getAlias('@web') ?>/favicon_io/favicon.ico" type="image/x-icon">
    <?php $this->head() ?>
    <!-- Tambahkan file custom.css -->
    <?= Html::cssFile('@web/css/helper.css') ?>
    <!-- custom chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
</head>
<body class="hold-transition sidebar-mini sidebar-mini-xs nav-compact layout-navbar-fixed layout-fixed">
<?php $this->beginBody() ?>

<div class="wrapper">
    <!-- Navbar -->
    <?= $this->render('navbar', ['assetDir' => $assetDir]) ?>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <?= $this->render('sidebar', ['assetDir' => $assetDir]) ?>

    <!-- Content Wrapper. Contains page content -->
    <?= $this->render('content', ['content' => $content, 'assetDir' => $assetDir]) ?>
    <!-- /.content-wrapper -->

    <!-- Control Sidebar -->
    <?= $this->render('control-sidebar') ?>
    <!-- /.control-sidebar -->

    <!-- Main Footer -->
    <?= $this->render('footer') ?>
</div>

<?php $this->endBody() ?>
<!-- <script>
    Pusher.logToConsole = false;

    var pusher = new Pusher('<?= Yii::$app->params['pusher']['key'] ?>', {
        cluster: '<?= Yii::$app->params['pusher']['cluster'] ?>'
    });

    var channel = pusher.subscribe('ppid-notification');

    channel.bind('new-notification', function(data) {
        console.log('Notif baru:', data);

        // Ambil notifikasi terbaru
        $.get('/notification/latest', function(data) {
            $('#notif-badge').text(data.unreadCount);
            $('#notif-list').html(data.html);
        });
    });
</script> -->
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
</body>
</html>
<?php $this->endPage() ?>
<?php
Modal::begin([
    'title' => '',
    'id' => 'modal',
    'size' => Modal::SIZE_EXTRA_LARGE,
]);

echo '<div id="modalContent"></div>';

Modal::end();
?>