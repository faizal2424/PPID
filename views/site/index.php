<?php
use kartik\select2\Select2;
use app\components\PpidHelper;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use app\models\Opd;
use yii\widgets\ActiveForm;

$this->title = Yii::$app->name;
$this->params['breadcrumbs'] = [['label' => $this->title]];
$summary = \app\helpers\PermohonanStatHelper::summary();

$tahunSelected = Yii::$app->request->get('tahun', date('Y'));
$opdIdSelected = Yii::$app->request->get('opdId');
?>
<div class="container-fluid">
    <!-- <div class="row">
        <div class="col-lg-6">
            <?= \hail812\adminlte\widgets\Alert::widget([
                'type' => 'success',
                'body' => '<h3>Congratulation!</h3>',
            ]) ?>
            <?= \hail812\adminlte\widgets\Callout::widget([
                'type' => 'danger',
                'head' => 'I am a danger callout!',
                'body' => 'There is a problem that we need to fix. A wonderful serenity has taken possession of my entire soul, like these sweet mornings of spring which I enjoy with my whole heart.'
            ]) ?>
        </div>
    </div> -->
    <div class="row">
    <!-- Dummy Data for PPID Stats -->

    <!-- Total Requests -->
    <div class="col-12 col-sm-6 col-md-3">
        <?= \hail812\adminlte\widgets\InfoBox::widget([
            'text' => 'Total Permohonan',
            'number' =>  $summary['total'].' <small>Requests</small>',
            'icon' => 'fas fa-file-alt',
        ]) ?>
    </div>

    <!-- Approved Requests -->
    <div class="col-12 col-sm-6 col-md-3">
        <?= \hail812\adminlte\widgets\InfoBox::widget([
            'text' => 'Permohonan Disetujui',
            'number' =>  $summary['disetujui'].' <small>Approved</small>',
            'icon' => 'fas fa-check-circle',
        ]) ?>
    </div>

    <!-- Pending Requests -->
    <div class="col-12 col-sm-6 col-md-3">
        <?= \hail812\adminlte\widgets\InfoBox::widget([
            'text' => 'Permohonan Diproses',
            'number' => $summary['diproses'].' <small>On Process</small>',
            'icon' => 'fas fa-clock',
        ]) ?>
    </div>

    <!-- Rejected Requests -->
    <div class="col-12 col-sm-6 col-md-3">
        <?= \hail812\adminlte\widgets\InfoBox::widget([
            'text' => 'Permohonan Ditolak',
            'number' => $summary['ditolak'].' <small>Rejected</small>',
            'icon' => 'fas fa-times-circle',
        ]) ?>
    </div>
</div>

    <!-- <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'CPU Traffic',
                'number' => '10 <small>%</small>',
                'icon' => 'fas fa-cog',
                
            ]) ?>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'CPU Traffic',
                'number' => '10 <small>%</small>',
                'icon' => 'fas fa-cog',
            ]) ?>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'CPU Traffic',
                'number' => '10 <small>%</small>',
                'icon' => 'fas fa-cog',
            ]) ?>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'CPU Traffic',
                'number' => '10 <small>%</small>',
                'icon' => 'fas fa-cog',
            ]) ?>
        </div>
    </div> -->

    <!-- <div class="row">
        <div class="col-md-4 col-sm-6 col-12">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'Messages',
                'number' => '1,410',
                'icon' => 'far fa-envelope',
            ]) ?>
        </div>
        <div class="col-md-4 col-sm-6 col-12">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'Bookmarks',
                'number' => '410',
                 'theme' => 'success',
                'icon' => 'far fa-flag',
            ]) ?>
        </div>
        <div class="col-md-4 col-sm-6 col-12">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'Uploads',
                'number' => '13,648',
                'theme' => 'gradient-warning',
                'icon' => 'far fa-copy',
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 col-sm-6 col-12">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'Bookmarks',
                'number' => '41,410',
                'icon' => 'far fa-bookmark',
                'progress' => [
                    'width' => '70%',
                    'description' => '70% Increase in 30 Days'
                ]
            ]) ?>
        </div>
        <div class="col-md-4 col-sm-6 col-12">
            <?php $infoBox = \hail812\adminlte\widgets\InfoBox::begin([
                'text' => 'Likes',
                'number' => '41,410',
                'theme' => 'success',
                'icon' => 'far fa-thumbs-up',
                'progress' => [
                    'width' => '70%',
                    'description' => '70% Increase in 30 Days'
                ]
            ]) ?>
            <?= \hail812\adminlte\widgets\Ribbon::widget([
                'id' => $infoBox->id.'-ribbon',
                'text' => 'Ribbon',
            ]) ?>
            <?php \hail812\adminlte\widgets\InfoBox::end() ?>
        </div>
        <div class="col-md-4 col-sm-6 col-12">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'Events',
                'number' => '41,410',
                'theme' => 'gradient-warning',
                'icon' => 'far fa-calendar-alt',
                'progress' => [
                    'width' => '70%',
                    'description' => '70% Increase in 30 Days'
                ],
                'loadingStyle' => true
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <?= \hail812\adminlte\widgets\SmallBox::widget([
                'title' => '150',
                'text' => 'New Orders',
                'icon' => 'fas fa-shopping-cart',
            ]) ?>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <?php $smallBox = \hail812\adminlte\widgets\SmallBox::begin([
                'title' => '150',
                'text' => 'New Orders',
                'icon' => 'fas fa-shopping-cart',
                'theme' => 'success'
            ]) ?>
            <?= \hail812\adminlte\widgets\Ribbon::widget([
                'id' => $smallBox->id.'-ribbon',
                'text' => 'Ribbon',
                'theme' => 'warning',
                'size' => 'lg',
                'textSize' => 'lg'
            ]) ?>
            <?php \hail812\adminlte\widgets\SmallBox::end() ?>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <?= \hail812\adminlte\widgets\SmallBox::widget([
                'title' => '44',
                'text' => 'User Registrations',
                'icon' => 'fas fa-user-plus',
                'theme' => 'gradient-success',
                'loadingStyle' => true
            ]) ?>
        </div>
    </div> -->
    <div class="row">
        <!-- filter -->
        <div class="col-12">
         
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Filter Chart</h5>
                </div>
                <div class="card-body">
                     <?php $form = ActiveForm::begin([
                        'method' => 'get',
                        'action' => ['site/index'],
                        'options' => ['class' => 'form-group row', 'id' => 'filter-form'],
                    ]); ?>

                    <div class="form-group col-md-4 mb-2">
                        <?= Select2::widget([
                            'name' => 'tahun',
                            'value' => $tahunSelected,
                            'data' => array_combine(range(date('Y'), 2020), range(date('Y'), 2020)),
                            'options' => ['placeholder' => 'Pilih Tahun'],
                            'pluginOptions' => ['allowClear' => true],
                        ]) ?>
                    </div>

                    <?php if (PpidHelper::isPpidUtama() || PpidHelper::isPpidStaff()): ?>
                        <div class="form-group col-md-5 mb-2">
                            <?= Select2::widget([
                                'name' => 'opdId',
                                'value' => $opdIdSelected,
                                'data' => ArrayHelper::map(Opd::find()->all(), 'id', 'nama_opd'),
                                'options' => ['placeholder' => 'Pilih OPD'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group col-md-3 mb-2">
                        <?= Html::submitButton('Tampilkan', ['class' => 'btn btn-primary w-100']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>

        <!-- Pie Chart Card -->
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Statistik - Distribusi Permohonan</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" width="400" height="400"></canvas>
                </div>
            </div>
        </div>

        <!-- Line Chart Card -->
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Statistik - Waktu Proses</h5>
                </div>
                <div class="card-body">
                    <canvas id="timeProcessChart" width="400" height="400"></canvas>
                </div>
            </div>
        </div>

        <!-- Stacked Bar Chart Card -->
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Statistik - Tren Status Permohonan per Bulan</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusTrendChart" width="400" height="400"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>


<?php

$url = \yii\helpers\Url::to(['/site/chart-data', 'tahun' => date('Y')]);

$script = <<<JS
const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const statusTypes = ['Menunggu', 'Diproses', 'Disetujui', 'Ditolak'];
const statusColors = {
    'Menunggu': '#36A2EB',
    'Diproses': '#FFCE56',
    'Disetujui': '#63ff93',
    'Ditolak': '#FF6384'
};

// === FETCH DATA CHART ===
fetch('$url')
    .then(response => response.json())
    .then(data => {
        renderStatusPieChart(data.status);
        renderWaktuProsesChart(data.waktuProses);
        renderStatusTrendChart(data.statusTrend);
    });

// === STATUS PIE CHART ===
function renderStatusPieChart(statusData) {
    const ctx = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: statusData.map(item => item.status_verifikasi),
            datasets: [{
                label: 'Permohonan per Status',
                data: statusData.map(item => item.jumlah),
                backgroundColor: statusData.map(item => statusColors[item.status_verifikasi] || '#ccc'),
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    callbacks: {
                        label: context => context.parsed + ' Permohonan'
                    }
                }
            }
        }
    });
}

// === LINE CHART: WAKTU PROSES ===
function renderWaktuProsesChart(waktuData) {
    const ctx = document.getElementById('timeProcessChart').getContext('2d');
    const values = Array(12).fill(null);
    waktuData.forEach(item => {
        const idx = parseInt(item.bulan) - 1;
        values[idx] = parseFloat(item.rata_hari);
    });

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: bulanLabels,
            datasets: [{
                label: 'Rata-rata Waktu Proses (hari)',
                data: values,
                borderColor: '#00a65a',
                backgroundColor: 'rgba(0, 166, 90, 0.2)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true },
                tooltip: {
                    callbacks: {
                        label: context => context.parsed.y + ' hari'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Hari'
                    }
                }
            }
        }
    });
}

// === STACKED BAR CHART: STATUS PER BULAN ===
function renderStatusTrendChart(statusTrendData) {
    const ctx = document.getElementById('statusTrendChart').getContext('2d');
    
    // Inisialisasi 0 untuk tiap bulan x status
    const monthlyStatus = {};
    statusTypes.forEach(status => {
        monthlyStatus[status] = Array(12).fill(0);
    });

    statusTrendData.forEach(item => {
        const monthIndex = parseInt(item.bulan) - 1;
        const status = item.status_verifikasi;
        if (monthlyStatus[status] !== undefined) {
            monthlyStatus[status][monthIndex] = parseInt(item.jumlah);
        }
    });

    const datasets = statusTypes.map(status => ({
        label: status,
        data: monthlyStatus[status],
        backgroundColor: statusColors[status],
        stack: 'permohonan'
    }));

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: bulanLabels,
            datasets: datasets
        },
        options: {
            responsive: true,
            plugins: {
                tooltip: {
                    mode: 'index',
                    intersect: false
                },
                legend: {
                    position: 'top'
                }
            },
            scales: {
                x: { stacked: true },
                y: {
                    stacked: true,
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Permohonan'
                    }
                }
            }
        }
    });
}
JS;

$this->registerJs($script);
?>


</div>