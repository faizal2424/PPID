<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;

$this->title = $name;
$this->params['breadcrumbs'] = [['label' => $this->title]];
?>

<div class="container-fluid d-flex justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="row w-100 justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-danger text-white">
                    <h3 class="m-0">
                        <i class="fas fa-exclamation-triangle"></i>
                        <?= Html::encode($name) ?>
                    </h3>
                </div>
                <div class="card-body">
                    <h6 class="card-title"><?= nl2br(Html::encode($message)) ?></h6>
                    <p class="card-text">
                        The above error occurred while the Web server was processing your request.
                        Please contact us if you think this is a server error. Thank you.<br><br>
                        Meanwhile, you may <?= Html::a('return to dashboard', Yii::$app->homeUrl); ?> or try using the search form.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
