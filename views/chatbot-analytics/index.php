<?php
/** @var yii\web\View $this */
/** @var array $stats */
/** @var array $topQuestions */
/** @var array $ratio */
/** @var array $dailyTrend */

use yii\helpers\Json;

$this->title = 'Dashboard Monitoring Chatbot CERDAS';
?>

<div class="container-fluid mt-4">

  <h2 class="mb-4 fw-bold">📊 Dashboard Monitoring Chatbot CERDAS</h2>

  <div class="row g-4">

    <!-- Total Pesan -->
    <div class="col-md-3">
      <div class="card shadow-sm text-center p-3 border-0">
        <h6 class="text-muted">Total Pesan</h6>
        <h2 class="fw-bold text-primary"><?= $stats['totalMessages'] ?></h2>
      </div>
    </div>

    <!-- Pengguna Unik -->
    <div class="col-md-3">
      <div class="card shadow-sm text-center p-3 border-0">
        <h6 class="text-muted">Pengguna Unik</h6>
        <h2 class="fw-bold text-success"><?= $stats['uniqueUsers'] ?></h2>
      </div>
    </div>

    <!-- Rata-rata Pesan per User -->
    <div class="col-md-3">
      <div class="card shadow-sm text-center p-3 border-0">
        <h6 class="text-muted">Rata-rata Pesan/User</h6>
        <h2 class="fw-bold text-warning"><?= $stats['avgPerUser'] ?></h2>
      </div>
    </div>

    <!-- Rasio Human vs Bot -->
    <div class="col-md-3">
      <div class="card shadow-sm text-center p-3 border-0">
        <h6 class="text-muted">Rasio Human vs Bot</h6>
        <h2 class="fw-bold text-info"><?= $ratio['human'] ?> : <?= $ratio['bot'] ?></h2>
      </div>
    </div>
  </div>

  <hr class="my-4">

  <div class="row g-4">

    <!-- Grafik Tren Harian -->
    <div class="col-md-6">
      <div class="card shadow-sm p-3 border-0">
        <h5 class="mb-3">📅 Aktivitas Harian</h5>
        <canvas id="dailyChart"></canvas>
      </div>
    </div>

    <!-- Grafik Rasio -->
    <div class="col-md-6">
      <div class="card shadow-sm p-3 border-0">
        <h5 class="mb-3">👥 Distribusi Pesan (Human vs Bot)</h5>
        <canvas id="ratioChart"></canvas>
      </div>
    </div>

    <!-- Grafik Pertanyaan Populer -->
    <div class="col-md-12">
      <div class="card shadow-sm p-3 border-0 mt-4">
        <h5 class="mb-3">💬 Pertanyaan Terpopuler</h5>
        <canvas id="topQuestionChart"></canvas>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data dari PHP
const dailyTrend = <?= Json::encode($dailyTrend) ?>;
const ratio = <?= Json::encode($ratio) ?>;
const topQuestions = <?= Json::encode($topQuestions) ?>;

// === Grafik Aktivitas Harian ===
const dailyLabels = dailyTrend.map(d => d.day);
const dailyValues = dailyTrend.map(d => d.total);
new Chart(document.getElementById('dailyChart'), {
  type: 'line',
  data: {
    labels: dailyLabels,
    datasets: [{
      label: 'Jumlah Pesan',
      data: dailyValues,
      fill: true,
      tension: 0.3
    }]
  }
});

// === Grafik Rasio Human vs Bot ===
new Chart(document.getElementById('ratioChart'), {
  type: 'doughnut',
  data: {
    labels: ['Human', 'Bot'],
    datasets: [{
      data: [ratio.human, ratio.bot],
      backgroundColor: ['#4e73df','#36b9cc']
    }]
  }
});

// === Grafik Top Pertanyaan ===
new Chart(document.getElementById('topQuestionChart'), {
  type: 'bar',
  data: {
    labels: topQuestions.map(q => q.question),
    datasets: [{
      label: 'Jumlah Ditanyakan',
      data: topQuestions.map(q => q.total),
      backgroundColor: '#1cc88a'
    }]
  }
});
</script>
