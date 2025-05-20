<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Opd $model */

$this->title = $model->nama_opd;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Opds'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="opd-view">


    <!-- <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p> -->

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            // 'nama_opd',
            'alamat:ntext',
            'phone',
            'email:email',
            [
                'attribute' => 'website',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::a($model->website, $model->website, ['target' => '_blank', 'rel' => 'noopener']);
                },
            ],
            'jenis',
        ],
    ]) ?>

</div>
