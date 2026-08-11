<?php
/**
 * admin/analytics.php — charts built from api/get_analytics.php using Chart.js.
 */
require_once __DIR__ . '/../includes/auth.php';
require_login();

$pageTitle = 'Analytics';
$adminActive = 'analytics';
$includeCharts = true; // tells the footer to load Chart.js
require __DIR__ . '/includes/admin_header.php';
?>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="card card-fs h-100">
      <div class="card-header"><i class="bi bi-pie-chart"></i> Incidents by Type</div>
      <div class="card-body"><canvas id="chartType" height="220"></canvas></div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card card-fs h-100">
      <div class="card-header"><i class="bi bi-diagram-3"></i> Status Breakdown</div>
      <div class="card-body"><canvas id="chartStatus" height="220"></canvas></div>
    </div>
  </div>
  <div class="col-12">
    <div class="card card-fs">
      <div class="card-header"><i class="bi bi-graph-up"></i> Incidents by Month (Last 6 Months)</div>
      <div class="card-body"><canvas id="chartMonth" height="110"></canvas></div>
    </div>
  </div>
</div>

<script>
(async function () {
  const BASE = window.ODRMS_BASE || "";
  const RED = "#b21f1f", ORANGE = "#f26722", GREEN = "#2f9e44",
        INK = "#1f2933", GREY = "#adb5bd";

  const res = await fetch(BASE + "/api/get_analytics.php");
  const data = await res.json();
  if (!data.ok) return;

  // Incidents by type (doughnut)
  new Chart(document.getElementById("chartType"), {
    type: "doughnut",
    data: {
      labels: data.by_type.map(d => d.label),
      datasets: [{
        data: data.by_type.map(d => d.value),
        backgroundColor: [RED, ORANGE, "#f59f00", GREEN, INK, GREY],
      }],
    },
    options: { plugins: { legend: { position: "bottom" } } },
  });

  // Status breakdown (bar)
  new Chart(document.getElementById("chartStatus"), {
    type: "bar",
    data: {
      labels: data.by_status.map(d => d.label),
      datasets: [{
        label: "Reports",
        data: data.by_status.map(d => d.value),
        backgroundColor: [RED, "#f59f00", GREEN],
        borderRadius: 6,
      }],
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
  });

  // Incidents by month (line)
  new Chart(document.getElementById("chartMonth"), {
    type: "line",
    data: {
      labels: data.by_month.map(d => d.label),
      datasets: [{
        label: "Incidents",
        data: data.by_month.map(d => d.value),
        borderColor: RED,
        backgroundColor: "rgba(178,31,31,0.12)",
        fill: true,
        tension: 0.35,
        pointBackgroundColor: RED,
      }],
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
  });
})();
</script>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
