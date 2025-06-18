<?php
use yii\helpers\Html;

/** @var \yii\web\View $this view component instance */
/** @var \yii\mail\MessageInterface $message the message being composed */
/** @var string $content main view render result */
?>
<?php $this->beginPage() ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=<?= Yii::$app->charset ?>" />
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
        <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            background: #ffffff;
            border: 1px solid #ddd;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0066cc;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #888;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .ttd {
            margin-top: 30px;
        }
        .ttd img {
            height: 60px;
            margin-bottom: 5px;
        }
        .ttd-info {
            font-size: 13px;
            color: #555;
        }
    </style>
</head>
<body>
    <?php $this->beginBody() ?>
    <div class="email-container">
        <div class="header">
            <img src="<?= Yii::$app->request->hostInfo ?>/img/ppid_semarang_biru.png" alt="Logo Kominfo" style="height: 60px;">
            <h2>Pemerintah Kabupaten Semarang</h2>
        </div>

        <?= $content ?>

        <div class="ttd">
            <p>Hormat kami,</p>
            <!-- <img src="<?= Yii::$app->request->hostInfo ?>/images/ttd-kominfo.png" alt="TTD Digital"> -->
            <div class="ttd-info">
                <strong>PPID Pemerintah Kabupaten Semarang</strong><br>
               Jl. Diponegoro No. 14, Gedung D, Ungaran, Kab.Semarang<br>
                Email: ppid@semarangkab.go.id
            </div>
        </div>

        <div class="footer">
            Email ini dikirim otomatis oleh sistem PPID.<br>
            Jangan balas email ini.
        </div>
    </div>
    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
