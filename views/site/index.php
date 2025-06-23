<?php
use kartik\select2\Select2;
use app\components\PpidHelper;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use app\models\Opd;
use yii\widgets\ActiveForm;
use kartik\daterange\DateRangePicker;
use yii\web\JsExpression;
$this->title = Yii::$app->name;
$this->params['breadcrumbs'] = [['label' => $this->title]];
$summary = \app\helpers\PermohonanStatHelper::summary();
$app_summary = \app\helpers\AppStatHelper::summary();

$tahunSelected = Yii::$app->request->get('tahun', date('Y'));
$opdIdSelected = Yii::$app->request->get('opdId');
$dataTahun = array_combine($years = array_reverse(range(2020, date('Y'))), $years);

?>

<div class="container-fluid">
    <div class="row">
        <?php if (PpidHelper::isPpidUtama()): ?>
            <div class="col-md-12">
                <div class="callout <?= ($app_summary['pic_belum_verifikasi'] ?? 0) > 0 ? 'callout-warning' : 'callout-success' ?>">
                    <h5><i class="fas fa-user-check"></i> PIC OPD</h5>
                    <p>
                        <?php if (($app_summary['pic_belum_verifikasi'] ?? 0) > 0): ?>
                            Ada <strong><?= Html::encode($app_summary['pic_belum_verifikasi']) ?> user</strong> PIC OPD yang belum diverifikasi.
                            <?= Html::a('Klik di sini untuk memverifikasi', ['pic-opd/list'], ['class' => 'btn btn-sm btn-outline-primary ml-2']) ?>
                        <?php else: ?>
                            Semua PIC sudah terverifikasi.
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>


        <!-- Total Requests -->
        <div class="col-12 col-sm-6 col-md-3">
            <a href="<?= \yii\helpers\Url::to(['/permohonan-informasi']) ?>" class="text-dark" style="text-decoration: none;">
                <?= \hail812\adminlte\widgets\InfoBox::widget([
                    'text' => '<strong>Total Permohonan</strong>',
                    'number' => Html::encode($summary['total'] ?? 0) . ' <small>Requests</small>',
                    'icon' => 'fas fa-file-alt',
                    'contentOptions' => ['class' => 'info-box-content shimmer']
                ]) ?>
            </a>
        </div>


        <!-- Approved Requests -->
        <div class="col-12 col-sm-6 col-md-3">
            <a href="<?= \yii\helpers\Url::to(['permohonan-informasi/index', 'PermohonanInformasi[status_verifikasi]' => 'Disetujui']) ?>" class="text-dark" style="text-decoration: none;">
                <?= \hail812\adminlte\widgets\InfoBox::widget([
                    'text' => '<strong>Permohonan Disetujui</strong>',
                    'number' => $summary['disetujui'] . ' <small>Approved</small>',
                    'icon' => 'fas fa-check-circle',
                    'contentOptions' => ['class' => 'info-box-content shimmer']
                ]) ?>
            </a>
        </div>


        <!-- Pending Requests -->
        <div class="col-12 col-sm-6 col-md-3">
            <a href="<?= \yii\helpers\Url::to(['permohonan-informasi/index', 'PermohonanInformasi[status_verifikasi]' => 'Menunggu']) ?>" class="text-dark" style="text-decoration: none;">
                <?= \hail812\adminlte\widgets\InfoBox::widget([
                    'text' => '<strong>Permohonan Diproses</strong>',
                    'number' => $summary['diproses'].' <small>On Process</small>',
                    'icon' => 'fas fa-clock',
                    'contentOptions' => ['class' => 'info-box-content shimmer']
                ]) ?>
            </a>
        </div>
                
        <!-- Rejected Requests -->
        <div class="col-12 col-sm-6 col-md-3">
            <a href="<?= \yii\helpers\Url::to(['permohonan-informasi/index', 'PermohonanInformasi[status_verifikasi]' => 'Ditolak']) ?>" class="text-dark" style="text-decoration: none;">
                <?= \hail812\adminlte\widgets\InfoBox::widget([
                    'text' => '<strong>Permohonan Ditolak</strong>',
                    'number' => $summary['ditolak'].' <small>Rejected</small>',
                    'icon' => 'fas fa-times-circle',
                    'contentOptions' => ['class' => 'info-box-content shimmer']

                ]) ?>
            </a>
        </div>
    </div>

    <div class="row">
        <!-- filter -->
        <div class="col-12">
            <div class="card ">
                <!-- <div class="card-header">
                    <h5 class="card-title">Filter Chart</h5>
                </div> -->
                <div class="card-body">
                        <?php $form = ActiveForm::begin([
                        'method' => 'get',
                        'action' => ['site/index'],
                        'options' => ['class' => 'form-group row', 'id' => 'filter-form'],
                    ]); ?>

                    <div class="form-group col-md-4 mb-2">
                        <?= Html::label('Tahun', 'tahun', ['class' => 'form-label']) ?>
                        <?= Select2::widget([
                            'name' => 'tahun',
                            'value' => $tahunSelected,
                            'data' => $dataTahun,
                            'options' => ['placeholder' => 'Pilih Tahun'],
                            'pluginOptions' => ['allowClear' => true],
                        ]) ?>
                    </div>

                    <?php if (PpidHelper::isPpidUtama() || PpidHelper::isPpidStaff()): ?>
                        <div class="form-group col-md-5 mb-2">
                            <?= Html::label('Perangkat Daerah', 'opdId', ['class' => 'form-label']) ?>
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
                        <label class="form-label" for="button">Aksi</label>
                        <?= Html::submitButton('Tampilkan', ['class' => 'btn btn-primary w-100']) ?>
                    </div>
                        <!-- <div class="form-group col-md-3 mb-2">
                        <?= Html::a('Reset', ['site/index'], ['class' => 'btn btn-secondary w-100']) ?>
                        </div> -->

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>

        <!-- Pie Chart Card -->
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card card-primary">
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
            <div class="card card-warning">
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
            <div class="card card-info">
                <div class="card-header">
                    <h5 class="card-title">Statistik - Tren Status Permohonan per Bulan</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusTrendChart" width="400" height="400"></canvas>
                </div>
            </div>
        </div>
    </div>

    <?php if(PpidHelper::isPpidUtama() || PpidHelper::isPpidStaff()): ?>
    <!-- visitor chart -->
    <div class="row">
        <div class="col-12">
            <div class="card card-danger shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Statistik - Visitor</h5>
                </div>
                <div class="card-body">
                    <select id="filterType" class="form-select w-auto">
                        <option value="month">Bulan Ini</option>
                        <option value="day">Hari Ini</option>
                        <option value="year">Tahun Ini</option>
                        <option value="custom">== Custom Range ==</option>
                    </select>
                    <br />                
                    <div id="customRange" class="row g-3 mb-3 d-none">
                        <div class="col-md-5">
                            <?= Html::label('Tanggal Awal', 'awal', ['class' => 'form-label']) ?>
                            <input type="date" id="startDate" class="form-control" placeholder="Mulai">
                        </div>
                        <div class="col-md-5">
                            <?= Html::label('Tanggal Akhir', 'akhir', ['class' => 'form-label']) ?>
                            <input type="date" id="endDate" class="form-control" placeholder="Selesai">
                        </div>
                        <div class="col-md-2">
                            <?= Html::label('Aksi', 'aksi', ['class' => 'form-label']) ?>
                            <button id="applyCustomRange" class="btn btn-primary w-100">Terapkan</button>
                        </div>
                    </div>

                    <canvas id="visitorChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php

$url = \yii\helpers\Url::to(['/site/chart-data', 'tahun' => date('Y')]);

$script = <<<JS
// ganti backgorund
document.getElementById('w1-icon').className = 'info-box-icon bg-success';
document.getElementById('w2-icon').className = 'info-box-icon bg-warning';
document.getElementById('w3-icon').className = 'info-box-icon bg-danger';

const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const statusTypes = ['Menunggu', 'Diproses', 'Disetujui', 'Ditolak'];
const statusColors = {
    'Menunggu': '#36A2EB',
    'Diproses': '#FFCE56',
    'Disetujui': '#63ff93',
    'Ditolak': '#FF6384'
};

$('#filter-form').on('submit', function(e) {
    e.preventDefault(); // cegah reload halaman
    const formData = $(this).serialize();
    $.ajax({
        url: '/site/chart-data?' + formData,
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            renderStatusPieChart(data.status);
            renderWaktuProsesChart(data.waktuProses);
            renderStatusTrendChart(data.statusTrend);
        },
        error: function(xhr, status, error) {
            console.error('Gagal memuat data chart:', error);
        }
    });
});

// === FETCH DATA CHART ===
// fetch('$url')
//     .then(response => response.json())
//     .then(data => {
//         renderStatusPieChart(data.status);
//         renderWaktuProsesChart(data.waktuProses);
//         renderStatusTrendChart(data.statusTrend);
//     });
// === AJAX DATA CHART ===
$.ajax({
    url: '$url',
    method: 'GET',
    dataType: 'json',
    success: function(data) {
        renderStatusPieChart(data.status);
        renderWaktuProsesChart(data.waktuProses);
        renderStatusTrendChart(data.statusTrend);
    },
    error: function(xhr, status, error) {
        console.error('Gagal memuat data chart:', error);
    }
});

// === STATUS PIE CHART ===
let statusChartInstance = null;

function renderStatusPieChart(statusData) {
    const ctx = document.getElementById('statusChart').getContext('2d');

    // Hancurkan chart lama jika sudah ada
    if (statusChartInstance !== null) {
        statusChartInstance.destroy();
    }

    const labels = statusData.map(function(item) { return item.status_verifikasi; });
    const data = statusData.map(function(item) { return item.jumlah; });
    const backgroundColor = labels.map(function(status) {
        return statusColors[status] || '#ccc';
    });

    statusChartInstance = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                label: 'Permohonan per Status',
                data: data,
                backgroundColor: backgroundColor,
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        generateLabels: function(chart) {
                            var dataset = chart.data.datasets[0];
                            return chart.data.labels.map(function(label, i) {
                                return {
                                    text: label + ' (' + dataset.data[i] + ')',
                                    fillStyle: dataset.backgroundColor[i],
                                    strokeStyle: '#fff',
                                    lineWidth: 2,
                                    index: i
                                };
                            });
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed + ' Permohonan';
                        }
                    }
                }
            }
        }
    });
}


// === LINE CHART: WAKTU PROSES ===
let timeProcessChartInstance = null;
function renderWaktuProsesChart(waktuData) {
    const ctx = document.getElementById('timeProcessChart').getContext('2d');
    // Hancurkan chart lama jika sudah ada
    if (timeProcessChartInstance !== null) {
        timeProcessChartInstance.destroy();
    }

    const values = Array(12).fill(null);
    waktuData.forEach(item => {
        const idx = parseInt(item.bulan) - 1;
        values[idx] = parseFloat(item.rata_hari);
    });

    timeProcessChartInstance = new Chart(ctx, {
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
let statusTrendDataInstance = null;
function renderStatusTrendChart(statusTrendData) {
    const ctx = document.getElementById('statusTrendChart').getContext('2d');
    // Hancurkan chart lama jika sudah ada
    if (statusTrendDataInstance !== null) {
        statusTrendDataInstance.destroy();
    }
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

    statusTrendDataInstance = new Chart(ctx, {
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
<?php if(!PpidHelper::isPpidDinas()): ?>
<?php
$this->registerJs(<<<JS
let visitorChart;

function initVisitorChart() {
    const ctx = document.getElementById('visitorChart').getContext('2d');
    visitorChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'Jumlah Kunjungan',
                data: [],
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            },
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });
}

function loadVisitorData(type, start = '', end = '') {
    const customDiv = $('#customRange');
    customDiv.toggleClass('d-none', type !== 'custom');

    let url = '/api/visitor-stats/dashboard?type=' + type;

    if (type === 'custom') {
        if (!start || !end) {
            alert('Isi kedua tanggal terlebih dahulu.');
            return;
        }
        url += '&start=' + start + '&end=' + end;
    }

    $.ajax({
        url: url,
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            const total = data.values.reduce(function(acc, val) { return acc + val; }, 0);

            visitorChart.data.labels = data.labels;
            visitorChart.data.datasets[0].data = data.values;
            visitorChart.data.datasets[0].label = 'Jumlah Kunjungan (' + total + ')';
            visitorChart.update();
        },
        error: function(err) {
            console.error('Gagal fetch data:', err);
        }
    });
}

$(document).ready(function() {
    initVisitorChart();

    // Saat select diubah
    $('#filterType').on('change', function() {
        const type = $(this).val();
        loadVisitorData(type);
    });

    // Saat tombol "Terapkan" diklik
    $('#applyCustomRange').on('click', function() {
        const start = $('#startDate').val();
        const end = $('#endDate').val();
        loadVisitorData('custom', start, end);
    });

    // Load awal
    loadVisitorData($('#filterType').val());
});
JS);
?>
<?php endif; ?>

</div>