<?php
$this->title = 'Dashboard Analisis Chatbot CERDAS';
use yii\helpers\Url;
?>

<div class="container mt-4">
    <h2 class="mb-3">🤖 Dashboard Analisis Chatbot CERDAS</h2>

    <div id="metrics" class="row g-3">
        <div class="col-md-3"><div class="card p-3 text-center"><h6>Total Chat</h6><h2 id="totalChat">-</h2></div></div>
        <div class="col-md-3"><div class="card p-3 text-center"><h6>Total Session</h6><h2 id="totalSession">-</h2></div></div>
        <div class="col-md-3"><div class="card p-3 text-center"><h6>Pesan Human</h6><h2 id="humanCount">-</h2></div></div>
        <div class="col-md-3"><div class="card p-3 text-center"><h6>Pesan AI</h6><h2 id="aiCount">-</h2></div></div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        <h4>📊 Analisis Interaksi</h4>
        <button id="refreshBtn" class="btn btn-primary btn-sm">🔄 Refresh</button>
    </div>

    <div class="row mt-3">
        <div class="col-md-6">
            <canvas id="typeChart"></canvas>
        </div>
        <div class="col-md-6">
            <canvas id="topQuestionsChart"></canvas>
        </div>
    </div>

    <hr class="mt-5">

    <h4>📜 Riwayat Chat Terbaru</h4>
    <table class="table table-striped mt-3" id="chatTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Session ID</th>
                <th>Tipe</th>
                <th>Pesan</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const fetchData = async () => {
    const res = await fetch('<?= Url::to(['chat/data']) ?>');
    const data = await res.json();

    // Update metrics
    document.getElementById('totalChat').innerText = data.totalChat;
    document.getElementById('totalSession').innerText = data.totalSession;
    document.getElementById('humanCount').innerText = data.typeCount.human;
    document.getElementById('aiCount').innerText = data.typeCount.ai;

    // Charts
    updateTypeChart(data.typeCount);
    updateQuestionsChart(data.topQuestions);
    updateTable(data.data);
};

let typeChart, questionsChart;

function updateTypeChart(typeCount) {
    const ctx = document.getElementById('typeChart').getContext('2d');
    if (typeChart) typeChart.destroy();
    typeChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Human', 'AI'],
            datasets: [{
                data: [typeCount.human, typeCount.ai],
                backgroundColor: ['#4e73df', '#1cc88a']
            }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });
}

function updateQuestionsChart(topQuestions) {
    const ctx = document.getElementById('topQuestionsChart').getContext('2d');
    if (questionsChart) questionsChart.destroy();
    questionsChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(topQuestions),
            datasets: [{
                label: 'Frekuensi Pertanyaan',
                data: Object.values(topQuestions),
                backgroundColor: '#36b9cc'
            }]
        },
        options: {
            scales: { y: { beginAtZero: true } },
            plugins: { legend: { display: false } }
        }
    });
}

function updateTable(data) {
    const tbody = document.querySelector('#chatTable tbody');
    tbody.innerHTML = '';
    data.slice(-10).reverse().forEach((row, i) => {
        const msg = row.message;
        const type = msg.type || '-';
        const content = msg.content || '-';
        const tr = `<tr>
            <td>${i + 1}</td>
            <td>${row.session_id}</td>
            <td>${type}</td>
            <td>${content}</td>
        </tr>`;
        tbody.insertAdjacentHTML('beforeend', tr);
    });
}

document.getElementById('refreshBtn').addEventListener('click', fetchData);
fetchData(); // initial load
</script>
