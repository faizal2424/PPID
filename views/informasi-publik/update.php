<?php

/* @var $this yii\web\View */
/* @var $model app\models\InformasiPublik */

$this->title = 'Update Informasi Publik: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Informasi Publiks', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <?=$this->render('_form', [
                        'model' => $model,
                        'detail' => $detail,
                    ]) ?>
                </div>
            </div>
        </div>
        <!--.card-body-->
    </div>
    <!--.card-->
</div>