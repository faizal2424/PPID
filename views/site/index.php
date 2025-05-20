<?php
$this->title = Yii::$app->name;
$this->params['breadcrumbs'] = [['label' => $this->title]];
$summary = \app\helpers\PermohonanStatHelper::summary();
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
            'number' => $summary['menunggu'].' <small>On Process</small>',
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
            <?php
                use yii\helpers\Html;
                use yii\helpers\ArrayHelper;
                use app\models\Opd;
            ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Filter Chart</h5>
                </div>
                <div class="card-body">
                    <?php echo Html::beginForm(['site/index'], 'get', ['class' => 'form-inline row']); ?>

                        <div class="form-group col-md-4 mb-2">
                            <?= Html::dropDownList(
                                'tahun',
                                Yii::$app->request->get('tahun'),
                                array_combine(range(date('Y'), 2020), range(date('Y'), 2020)),
                                ['prompt' => 'Pilih Tahun', 'class' => 'form-control w-100']
                            ) ?>
                        </div>

                        <div class="form-group col-md-5 mb-2">
                            <?= Html::dropDownList(
                                'opdId',
                                Yii::$app->request->get('opdId'),
                                ArrayHelper::map(Opd::find()->all(), 'id', 'nama_opd'),
                                ['prompt' => 'Pilih OPD', 'class' => 'form-control w-100']
                            ) ?>
                        </div>

                        <div class="form-group col-md-3 mb-2">
                            <?= Html::submitButton('Tampilkan', ['class' => 'btn btn-primary w-100']) ?>
                        </div>

                    <?php echo Html::endForm(); ?>
                </div>
            </div>
        </div>

        <!-- Bar Chart Card -->
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Bar Chart - Jumlah Permohonan</h5>
                </div>
                <div class="card-body">
                    <!-- <canvas id="barChart" width="400" height="400"></canvas> -->
                    <canvas id="statusChart" width="400" height="400"></canvas>
                </div>
            </div>
        </div>

        <!-- Line Chart Card -->
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Line Chart - Waktu Proses</h5>
                </div>
                <div class="card-body">
                    <!-- <canvas id="lineChart" width="400" height="400"></canvas> -->
                    <canvas id="monthlyChart" width="400" height="400"></canvas>
                </div>
            </div>
        </div>

        <!-- Pie Chart Card -->
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Pie Chart - Distribusi Permohonan</h5>
                </div>
                <div class="card-body">
                    <canvas id="pieChart" width="400" height="400"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
   
    // Pie Chart
    var ctxPie = document.getElementById('pieChart').getContext('2d');
    var pieChart = new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: ['Permohonan Diterima', 'Permohonan Ditolak', 'Permohonan Diproses'],
            datasets: [{
                data: [300, 50, 100], // Dummy data
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56'],
                hoverOffset: 4
            }]
        }
    });
</script>

<?php
$url = \yii\helpers\Url::to(['/site/chart-data', 'tahun' => date('Y')]);
$script = <<<JS
fetch('$url')
    .then(response => response.json())
    .then(data => {
        // // Status chart
        // const statusData = {
        //     labels: data.status.map(item => item.status_verifikasi),
        //     datasets: [{
        //         label: 'Permohonan per Status',
        //         data: data.status.map(item => item.jumlah),
        //         backgroundColor: ['#f39c12', '#00a65a', '#f56954', '#00c0ef']
        //     }]
        // };
        // new Chart(document.getElementById('statusChart'), {
        //     type: 'bar',
        //     data: statusData
        // });

        // Monthly chart
        const monthlyData = {
            labels: data.bulanan.map(item => 'Bulan ' + item.bulan),
            datasets: [{
                label: 'Permohonan per Bulan',
                data: data.bulanan.map(item => item.jumlah),
                backgroundColor: '#3c8dbc'
            }]
        };
        new Chart(document.getElementById('monthlyChart'), {
            type: 'line',
            data: monthlyData
        });

        // Status Pie Chart
        const statusPieData = {
            labels: data.status.map(item => item.status_verifikasi),
            datasets: [{
                label: 'Permohonan per Status',
                data: data.status.map(item => item.jumlah),
                backgroundColor: ['#f39c12', '#00a65a', '#f56954', '#00c0ef'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        };

        new Chart(document.getElementById('statusChart'), {
            type: 'pie',
            data: statusPieData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                return label;
                            }
                        }
                    }
                }
            }
        });

    });
JS;

$this->registerJs($script);
?>

</div>