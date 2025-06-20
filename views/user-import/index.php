<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Import User PPID Dinas';
?>

<div class="card shadow-sm border">
    <div class="card-header bg-primary text-white">
        <i class="fas fa-file-import"></i> <?= Html::encode($this->title) ?>
    </div>

    <div class="card-body">
        <?php $form = ActiveForm::begin([
            'action' => ['send-data'],
            'options' => ['enctype' => 'multipart/form-data']
        ]); ?>

        <div class="mb-3">
            <label for="excelFile" class="form-label"><strong>Upload File Excel</strong></label>
            <input type="file" name="excel_file" id="excelFile" accept=".xls,.xlsx" class="form-control">
            <div class="form-text">Format file: .xls atau .xlsx</div>
        </div>

        <div class="mb-3">
            <?= Html::submitButton('<i class="fas fa-upload"></i> Upload', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('<i class="fas fa-download"></i> Download Template Excel', Yii::$app->request->baseUrl . '/template_user_ppid_dinas.xlsx', ['class' => 'btn btn-secondary ms-2']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
