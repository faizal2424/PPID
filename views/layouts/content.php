<?php
/* @var $content string */

use yii\bootstrap4\Breadcrumbs;

if (!Yii::$app->user->isGuest) {

    $profile = Yii::$app->user->identity->profile;
    $opd = ($profile && $profile->opd_id && $profile->opd) ? $profile->opd->nama_opd : '';

    $roles = Yii::$app->authManager->getRolesByUser(Yii::$app->user->id);
    $roleNames = array_keys($roles);
    $roleLabel = !empty($roleNames) ? strtoupper(str_replace('-', ' ', $roleNames[0])) : 'TIDAK DIKETAHUI';

    $this->title = ($roleNames[0] === 'ppid-dinas') 
        ? "Hi, {$profile->name} | PIC PPID {$opd}" 
        : "Hi, {$profile->name} | {$roleLabel}";
} else {
    // Jika belum login
    $this->title = "Selamat datang di sistem informasi kami";
}

?>
<div class="content-wrapper bg-cover">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5 class="m-0">
                        <?php
                        if (!is_null($this->title)) {
                            echo \yii\helpers\Html::encode($this->title);
                        } else {
                            echo \yii\helpers\Inflector::camelize($this->context->id);
                        }
                        ?>
                    </h5>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <?php
                    echo Breadcrumbs::widget([
                        'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                        'options' => [
                            'class' => 'breadcrumb float-sm-right'
                        ]
                    ]);
                    ?>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <?= $content ?><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>