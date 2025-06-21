<?php
use yii\helpers\Html;
use yii\web\HttpException;

$code = $exception instanceof HttpException ? $exception->statusCode : 500;
$message = $exception->getMessage();
?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (Yii::$app->user->isGuest): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: '<?= Html::encode($message) ?> (<?= $code ?>)',
            confirmButtonText: 'Kembali'
        }).then(() => {
            window.location.href = '/';
        });
    </script>
<?php else: ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: '<?= Html::encode($message) ?> (<?= $code ?>)',
            confirmButtonText: 'Kembali'
        }).then(() => {
           history.back();
        });
    </script>
    <!-- <div class="alert alert-danger">
        <h2>Error <?= $code ?></h2>
        <p><?= Html::encode($message) ?></p>
    </div> -->
<?php endif; ?>
