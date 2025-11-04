<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;

$this->title = 'Upload FAQ ke RAG System';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="faq-upload">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">
                        <i class="fa fa-cloud-upload"></i> <?= Html::encode($this->title) ?>
                    </h3>
                </div>

                <?php $form = ActiveForm::begin([
                    'options' => [
                        'enctype' => 'multipart/form-data',
                        'class' => 'form-horizontal'
                    ]
                ]); ?>

                <div class="box-body">
                    
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i>
                        <strong>Informasi:</strong>
                        <ul class="mb-0">
                            <li>Upload file FAQ dalam format <strong>PDF, DOC, DOCX, XLS, XLSX</strong></li>
                            <li>Maksimal ukuran file: <strong>10MB</strong></li>
                            <li>File akan diproses secara otomatis menggunakan <strong>n8n + Supabase Vector Store</strong></li>
                            <li>Anda bisa upload <strong>multiple files</strong> sekaligus</li>
                        </ul>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-3 control-label">
                            Pilih File FAQ <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="file" 
                                   name="faq_files[]" 
                                   multiple 
                                   accept=".pdf,.doc,.docx,.xls,.xlsx"
                                   class="form-control"
                                   required>
                            <p class="help-block">
                                <i class="fa fa-paperclip"></i> 
                                Anda bisa memilih lebih dari satu file
                            </p>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-9 col-sm-offset-3">
                            <div class="well well-sm">
                                <h5><i class="fa fa-cogs"></i> Proses yang akan dilakukan:</h5>
                                <ol class="mb-0">
                                    <li>File akan dikirim ke n8n webhook</li>
                                    <li>Ekstraksi teks dari dokumen (PDF/Word/Excel)</li>
                                    <li>Generate embeddings menggunakan Google Gemini</li>
                                    <li>Simpan ke Supabase Vector Store</li>
                                    <li>Siap digunakan oleh Chatbot CERDAS (RAG)</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="box-footer">
                    <div class="col-sm-9 col-sm-offset-3">
                        <?= Html::submitButton(
                            '<i class="fa fa-upload"></i> Upload & Process',
                            ['class' => 'btn btn-primary btn-lg']
                        ) ?>
                        <?= Html::a(
                            '<i class="fa fa-list"></i> Lihat FAQ',
                            ['index'],
                            ['class' => 'btn btn-default btn-lg']
                        ) ?>
                    </div>
                </div>

                <?php ActiveForm::end(); ?>
            </div>

        </div>
    </div>
</div>

<style>
.faq-upload .well {
    background-color: #f9f9f9;
    border-left: 3px solid #3c8dbc;
}
.faq-upload .alert-info {
    border-left: 3px solid #31708f;
}
</style>
