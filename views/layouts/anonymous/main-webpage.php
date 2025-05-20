<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use app\assets\AppAsset;
use yii\bootstrap5\Modal;
use yii\helpers\Url;
AppAsset::register($this);
\hail812\adminlte3\assets\FontAwesomeAsset::register($this);
\hail812\adminlte3\assets\AdminLteAsset::register($this);
\hail812\adminlte3\assets\PluginAsset::register($this)->add(['sweetalert2', 'toastr']);
$this->registerCssFile('https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback');

$assetDir = Yii::$app->assetManager->getPublishedUrl('@vendor/almasaeed2010/adminlte/dist');

$publishedRes = Yii::$app->assetManager->publish('@vendor/hail812/yii2-adminlte3/src/web/js');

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
    <?= Html::cssFile('@web/css/style.css') ?>

    <script src="https://cdn.userway.org/widget.js" data-account="0DTAPuWwiZ"></script>
</head>
<body class="">
<?php $this->beginBody() ?>

<div class="wrapper">
    <?= $this->render('header', ['content' => $content, 'assetDir' => $assetDir]) ?>
    <?= $this->render('content', ['content' => $content, 'assetDir' => $assetDir]) ?>
    <?= $this->render('footer', ['content' => $content, 'assetDir' => $assetDir]) ?>
</div>

<?php $this->endBody() ?>

<!-- Popup for Speech Activation -->
<div id="speech-popup" class="popup" role="dialog" aria-modal="true" aria-labelledby="speech-popup-title">
    <div class="popup-content">
        <h2 id="speech-popup-title">Aktifkan Fitur Suara?</h2>
        <p>Apakah Anda ingin mengaktifkan fitur membaca teks dengan suara untuk memudahkan akses?</p>
        <?= Html::button('Ya', [
            'onclick' => 'activateSpeech(true)',
        ]) ?>
        <?= Html::button('Tidak', [
            'onclick' => 'activateSpeech(false)',
        ]) ?>
    </div>
</div>

<!-- WhatsApp Floating Button -->
<?= Html::a(
    Html::img('https://img.icons8.com/ios-filled/50/ffffff/whatsapp.png', ['alt' => 'WhatsApp']),
    'https://wa.me/6281234567890?text=Hi%20PPID',
    [
        'class' => 'wa-float',
        'target' => '_blank',
        'aria-label' => 'Hubungi PPID via WhatsApp'
    ]
) ?>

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