<?php
use yii\helpers\Html;

$this->title = 'Daftar FAQ di RAG System';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="faq-index">
    
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">
                <i class="fa fa-database"></i> <?= Html::encode($this->title) ?>
            </h3>
            <div class="box-tools pull-right">
                <?= Html::a(
                    '<i class="fa fa-plus"></i> Upload FAQ Baru',
                    ['upload'],
                    ['class' => 'btn btn-success btn-sm']
                ) ?>
            </div>
        </div>
        
        <div class="box-body">
            
            <div class="alert alert-warning">
                <i class="fa fa-code"></i>
                <strong>Coming Soon:</strong> 
                Halaman ini akan menampilkan daftar FAQ yang sudah tersimpan di Supabase Vector Store 
                melalui API query ke database Anda.
            </div>

            <div class="well">
                <h4><i class="fa fa-lightbulb-o"></i> Cara mengakses data FAQ dari Supabase:</h4>
                <ol>
                    <li>Buat API endpoint di Supabase atau gunakan REST API</li>
                    <li>Fetch data menggunakan <code>yii\httpclient\Client</code></li>
                    <li>Tampilkan menggunakan <code>GridView</code> atau <code>ListView</code></li>
                    <li>Tambahkan fitur search berdasarkan semantic search (vector similarity)</li>
                </ol>
            </div>

            <!-- Contoh placeholder table -->
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama File</th>
                        <th>Upload By</th>
                        <th>Upload Time</th>
                        <th>Status</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            <i class="fa fa-inbox"></i> 
                            Data akan ditampilkan dari Supabase
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>

</div>
