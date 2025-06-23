<?php

/* @var $this \yii\web\View */
/* @var $content string */

\hail812\adminlte3\assets\AdminLteAsset::register($this);
$this->registerCssFile('https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700');
$this->registerCssFile('https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css');
\hail812\adminlte3\assets\PluginAsset::register($this)->add(['sweetalert2', 'toastr']);
\hail812\adminlte3\assets\PluginAsset::register($this)->add(['fontawesome', 'icheck-bootstrap']);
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
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login | <?= Yii::$app->name ?></title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <?php $this->head() ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.net.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.rings.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.cells.min.js"></script>

<style>
#vanta-bg {
    position: absolute;
    top: 0;           /* posisi dari atas */
    left: 0;          /* posisi dari kiri */
    width: 100vw;     /* lebar penuh layar */
    height: 100vh;    /* tinggi penuh layar */
    z-index: -1;      /* di belakang konten login */
}
</style>

</head>
<body class="hold-transition login-page">
<?php  $this->beginBody() ?>
<div id="vanta-bg"></div>
<div class="login-box">
    <div class="login-logo text-center">
        <a href="<?= Yii::$app->homeUrl ?>">
            <img src="<?= Yii::$app->request->baseUrl ?>/img/ppid_semarang_biru.png"
            alt="Logo PPID Kab. Semarang"
            style="max-width: 85%; filter: drop-shadow(0 1px 1px rgba(0, 0, 0, 0.3));">

        </a>
    </div>
    <!-- /.login-logo -->

    <?= $content ?>
</div>

<!-- /.login-box -->

<?php $this->endBody() ?>
<script>
// VANTA.RINGS({
//   el: "#vanta-bg",
//   mouseControls: true,
//   touchControls: true,
//   backgroundColor: 0xf0f0f0,
//   color: 0x0033cc
// })

VANTA.NET({
  el: "#vanta-bg",
  mouseControls: true,
  touchControls: true,
  backgroundColor: 0xf0f0f0,
  color: 0x0066ff,     // warna garis
  points: 20.0,        // jumlah titik
  maxDistance: 13.0,   // jarak antar titik
  spacing: 15.0
})

// VANTA.CELLS({
//   el: "#vanta-bg",
//   mouseControls: true,
//   touchControls: true,
//   backgroundColor: 0xf5f5f5, // light grey background
//   color1: 0xcccccc,          // light grey cells
//   color2: 0x999999,          // darker grey for contrast
//   size: 1.5
// })

</script>
</body>
</html>
<?php $this->endPage() ?>