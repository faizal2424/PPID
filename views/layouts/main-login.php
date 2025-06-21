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
        
</head>
<body class="hold-transition login-page">
<?php  $this->beginBody() ?>
<div class="login-box">
    <div class="login-logo text-center">
        <a href="<?= Yii::$app->homeUrl ?>">
            <img src="<?= Yii::$app->request->baseUrl ?>/img/ppid_semarang_biru.png" alt="Logo PPID Kab. Semarang" style="max-width: 85%">
        </a>
    </div>
    <!-- /.login-logo -->

    <?= $content ?>
</div>
<!-- /.login-box -->

<?php $this->endBody() ?>

</body>
</html>
<?php $this->endPage() ?>