<?php
$this->title = 'Dashboard Analisis Chatbot CERDAS';
use yii\helpers\Url;
use yii\helpers\Html;
?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🤖 Dashboard Analisis Chatbot CERDAS</h2>
        <div>
            <select id="dateRange" class="form-select d-inline-block w-auto me-2">
                <option value="7">7 Hari Terakhir</option>
                <option value="30" selected>30 Hari Terakhir</option>
                <option value="90">90 Hari Terakhir</option>
            </select>
            <button id="refreshBtn" class="btn btn-primary">🔄 Refresh</button>
            <button id="exportBtn" class="btn btn-success">📥 Export</button>
        </div>
    </div>

    <!-- SECTION 1: KEY METRICS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Percakapan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalChat">-</div>
                            <small class="text-muted"><span id="chatGrowth">-</span> dari periode sebelumnya</small>
                        </div>
                        <div class="col-auto"><i class="fas fa-comments fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Session</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalSession">-</div>
                            <small class="text-muted">Active Users: <span id="activeUsers">-</span></small>
                        </div>
                        <div class="col-auto"><i class="fas fa-user-friends fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Avg Response Time</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="avgResponseTime">-</div>
                            <small class="text-muted">Avg Conv Length: <span id="avgConvLength">-</span> msg</small>
                        </div>
                        <div class="col-auto"><i class="fas fa-clock fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">CSAT Score</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="csatScore">-</div>
                            <div class="progress progress-sm mr-2">
                                <div class="progress-bar bg-warning" id="csatBar" role="progressbar" style="width: 0%"></div>
                            </div>
                        </div>
                        <div class="col-auto"><i class="fas fa-smile fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 2: PERFORMANCE METRICS -->
    <div class="row g-3 mb-4">
        <div class="col-md-2">
            <div class="card text-center p-3 shadow-sm">
                <h6 class="text-muted small">Completion Rate</h6>
                <h3 id="completionRate" class="mb-0">-</h3>
                <small class="text-success">Target: 75-85%</small>
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="card text-center p-3 shadow-sm">
                <h6 class="text-muted small">Containment Rate</h6>
                <h3 id="containmentRate" class="mb-0">-</h3>
                <small class="text-info">Bot Resolved</small>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card text-center p-3 shadow-sm">
                <h6 class="text-muted small">Handoff Rate</h6>
                <h3 id="handoffRate" class="mb-0">-</h3>
                <small class="text-warning">To Human</small>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card text-center p-3 shadow-sm">
                <h6 class="text-muted small">Fallback Rate</h6>
                <h3 id="fallbackRate" class="mb-0">-</h3>
                <small class="text-danger">Not Understood</small>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card text-center p-3 shadow-sm">
                <h6 class="text-muted small">Leads Captured</h6>
                <h3 id="leadsCount" class="mb-0">-</h3>
                <small class="text-primary">Contacts</small>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card text-center p-3 shadow-sm">
                <h6 class="text-muted small">Avg Session</h6>
                <h3 id="avgSession" class="mb-0">-</h3>
                <small class="text-secondary">messages</small>
            </div>
        </div>
    </div>

    <!-- SECTION 3: CHARTS -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">📈 Conversation Trend (30 Hari)</h6>
                </div>
                <div class="card-body">
                    <canvas id="trendChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">👤 User Type Distribution</h6>
                </div>
                <div class="card-body">
                    <canvas id="typeChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">❓ Top 10 Pertanyaan Pengguna</h6>
                </div>
                <div class="card-body">
                    <canvas id="topQuestionsChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">🏷️ Intent Categories</h6>
                </div>
                <div class="card-body">
                    <canvas id="intentChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">😊 Sentiment Analysis</h6>
                </div>
                <div class="card-body">
                    <canvas id="sentimentChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-secondary">⏰ Peak Hours Activity</h6>
                </div>
                <div class="card-body">
                    <canvas id="peakHoursChart" height="150"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 4: UNANSWERED QUESTIONS -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between">
                    <h6 class="m-0 font-weight-bold text-danger">⚠️ Pertanyaan Tidak Terjawab / Fallback</h6>
                    <span class="badge bg-danger" id="unansweredBadge">0</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="unansweredTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pertanyaan</th>
                                    <th>Frekuensi</th>
                                    <th>Last Seen</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 5: RECENT CONVERSATIONS -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">📜 Riwayat Percakapan Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="chatTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Session ID</th>
                                    <th>Timestamp</th>
                                    <th>Tipe</th>
                                    <th>Pesan</th>
                                    <th>Sentiment</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 6: USER JOURNEY -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">🛤️ User Journey & Drop-off Points</h6>
                </div>
                <div class="card-body">
                    <canvas id="journeyChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let charts = {};
let currentData = null;

const fetchData = async () => {
    const dateRange = document.getElementById('dateRange').value;
    const res = await fetch('<?= Url::to(['chatbot-analytics/data']) ?>?days=' + dateRange);
    const data = await res.json();
    currentData = data;

    updateMetrics(data);
    updateCharts(data);
    updateTables(data);
};

function updateMetrics(data) {
    // Key Metrics
    document.getElementById('totalChat').innerText = data.totalChat.toLocaleString();
    document.getElementById('totalSession').innerText = data.totalSession.toLocaleString();
    document.getElementById('activeUsers').innerText = data.activeUsers.toLocaleString();
    document.getElementById('chatGrowth').innerText = data.chatGrowth + '%';
    
    document.getElementById('avgResponseTime').innerText = data.avgResponseTime + 's';
    document.getElementById('avgConvLength').innerText = data.avgConvLength;
    
    document.getElementById('csatScore').innerText = data.csatScore + '%';
    document.getElementById('csatBar').style.width = data.csatScore + '%';

    // Performance Metrics
    document.getElementById('completionRate').innerText = data.completionRate + '%';
    document.getElementById('containmentRate').innerText = data.containmentRate + '%';
    document.getElementById('handoffRate').innerText = data.handoffRate + '%';
    document.getElementById('fallbackRate').innerText = data.fallbackRate + '%';
    document.getElementById('leadsCount').innerText = data.leadsCount;
    document.getElementById('avgSession').innerText = data.avgSession;
}

function updateCharts(data) {
    // 1. Trend Chart
    updateTrendChart(data.trendData);
    
    // 2. Type Distribution
    updateTypeChart(data.typeCount);
    
    // 3. Top Questions
    updateQuestionsChart(data.topQuestions);
    
    // 4. Intent Categories
    updateIntentChart(data.intentCategories);
    
    // 5. Sentiment Analysis
    updateSentimentChart(data.sentimentData);
    
    // 6. Peak Hours
    updatePeakHoursChart(data.peakHours);
    
    // 7. User Journey
    updateJourneyChart(data.journeyData);
}

function updateTrendChart(trendData) {
    const ctx = document.getElementById('trendChart').getContext('2d');
    if (charts.trend) charts.trend.destroy();
    
    charts.trend = new Chart(ctx, {
        type: 'line',
        data: {
            labels: trendData.labels,
            datasets: [{
                label: 'Total Conversations',
                data: trendData.values,
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
}

function updateTypeChart(typeCount) {
    const ctx = document.getElementById('typeChart').getContext('2d');
    if (charts.type) charts.type.destroy();
    
    charts.type = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Human', 'AI'],
            datasets: [{
                data: [typeCount.human, typeCount.ai],
                backgroundColor: ['#4e73df', '#1cc88a']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
}

function updateQuestionsChart(topQuestions) {
    const ctx = document.getElementById('topQuestionsChart').getContext('2d');
    if (charts.questions) charts.questions.destroy();
    
    charts.questions = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(topQuestions).slice(0, 10),
            datasets: [{
                label: 'Frekuensi',
                data: Object.values(topQuestions).slice(0, 10),
                backgroundColor: '#36b9cc'
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true } }
        }
    });
}

function updateIntentChart(intentCategories) {
    const ctx = document.getElementById('intentChart').getContext('2d');
    if (charts.intent) charts.intent.destroy();
    
    charts.intent = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(intentCategories),
            datasets: [{
                label: 'Jumlah',
                data: Object.values(intentCategories),
                backgroundColor: ['#f6c23e', '#e74a3b', '#858796', '#5a5c69', '#36b9cc']
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });
}

function updateSentimentChart(sentimentData) {
    const ctx = document.getElementById('sentimentChart').getContext('2d');
    if (charts.sentiment) charts.sentiment.destroy();
    
    charts.sentiment = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Positive', 'Neutral', 'Negative'],
            datasets: [{
                data: [sentimentData.positive, sentimentData.neutral, sentimentData.negative],
                backgroundColor: ['#1cc88a', '#36b9cc', '#e74a3b']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'right' } }
        }
    });
}

function updatePeakHoursChart(peakHours) {
    const ctx = document.getElementById('peakHoursChart').getContext('2d');
    if (charts.peakHours) charts.peakHours.destroy();
    
    charts.peakHours = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: peakHours.labels,
            datasets: [{
                label: 'Aktivitas per Jam',
                data: peakHours.values,
                backgroundColor: '#858796'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
}

function updateJourneyChart(journeyData) {
    const ctx = document.getElementById('journeyChart').getContext('2d');
    if (charts.journey) charts.journey.destroy();
    
    charts.journey = new Chart(ctx, {
        type: 'line',
        data: {
            labels: journeyData.stages,
            datasets: [{
                label: 'Users',
                data: journeyData.values,
                borderColor: '#e74a3b',
                backgroundColor: 'rgba(231, 74, 59, 0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' users (' + 
                                   (context.parsed.y / journeyData.values[0] * 100).toFixed(1) + '%)';
                        }
                    }
                }
            }
        }
    });
}

function updateTables(data) {
    // Unanswered Questions
    const unansweredTbody = document.querySelector('#unansweredTable tbody');
    unansweredTbody.innerHTML = '';
    document.getElementById('unansweredBadge').innerText = data.unansweredQuestions.length;
    
    data.unansweredQuestions.forEach((item, i) => {
        const tr = `<tr>
            <td>${i + 1}</td>
            <td>${item.question}</td>
            <td><span class="badge bg-danger">${item.count}</span></td>
            <td>${item.lastSeen}</td>
            <td><button class="btn btn-sm btn-primary" onclick="addToKB('${item.question}')">Add to KB</button></td>
        </tr>`;
        unansweredTbody.insertAdjacentHTML('beforeend', tr);
    });

    // Recent Chats
    const chatTbody = document.querySelector('#chatTable tbody');
    chatTbody.innerHTML = '';
    
    data.recentChats.slice(0, 20).forEach((row, i) => {
        const msg = row.message;
        const sentiment = getSentimentBadge(row.sentiment);
        const tr = `<tr>
            <td>${i + 1}</td>
            <td><code>${row.session_id.substring(0, 8)}</code></td>
            <td>${formatTimestamp(row.timestamp)}</td>
            <td><span class="badge bg-${msg.type === 'human' ? 'primary' : 'success'}">${msg.type}</span></td>
            <td>${truncate(msg.content, 80)}</td>
            <td>${sentiment}</td>
        </tr>`;
        chatTbody.insertAdjacentHTML('beforeend', tr);
    });
}

function getSentimentBadge(sentiment) {
    const badges = {
        positive: '<span class="badge bg-success">😊 Positive</span>',
        neutral: '<span class="badge bg-secondary">😐 Neutral</span>',
        negative: '<span class="badge bg-danger">😞 Negative</span>'
    };
    return badges[sentiment] || badges.neutral;
}

function formatTimestamp(ts) {
    if (!ts) return '-';
    const date = new Date(ts);
    return date.toLocaleString('id-ID');
}

function truncate(str, length) {
    if (!str) return '-';
    return str.length > length ? str.substring(0, length) + '...' : str;
}

function addToKB(question) {
    alert('Feature "Add to Knowledge Base" untuk pertanyaan: ' + question);
    // Implementasi untuk menambahkan ke knowledge base
}

// Export functionality
document.getElementById('exportBtn').addEventListener('click', () => {
    if (!currentData) return;
    
    const csvContent = generateCSV(currentData);
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'chatbot_analytics_' + new Date().toISOString().split('T')[0] + '.csv';
    a.click();
});

function generateCSV(data) {
    let csv = 'Metric,Value\n';
    csv += `Total Chat,${data.totalChat}\n`;
    csv += `Total Session,${data.totalSession}\n`;
    csv += `CSAT Score,${data.csatScore}%\n`;
    csv += `Completion Rate,${data.completionRate}%\n`;
    // ... tambahkan metrics lainnya
    return csv;
}

// Event Listeners
document.getElementById('refreshBtn').addEventListener('click', fetchData);
document.getElementById('dateRange').addEventListener('change', fetchData);

// Initial load
fetchData();

// Auto refresh every 5 minutes
setInterval(fetchData, 300000);
</script>

<style>
.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-info { border-left: 0.25rem solid #36b9cc !important; }
.border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
.progress-sm { height: 0.5rem; }
</style>
