<h3>Dashboard Monitoring Chatbot CERDAS</h3>

<div class="row">
  <div class="col-md-3">
    <div class="card p-3 text-center shadow">
      <h5>Total Pesan</h5>
      <h2><?= $totalMessages ?></h2>
    </div>
  </div>
</div>

<canvas id="chartRasio" width="400" height="200"></canvas>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartRasio');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Human', 'Bot'],
        datasets: [{
            label: 'Rasio Human vs Bot',
            data: [60, 40], // contoh data, nanti ambil dari query
        }]
    }
});
</script>
