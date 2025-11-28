<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php // app/Views/dashboard/index.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dashboard — Analytics</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ApexCharts (advanced charts) -->
  <script src="https://cdn.jsdelivr.net/npm/apexcharts@4.2.0/dist/apexcharts.min.js"></script>

  <style>
    :root{
      --card-radius: 12px;
      --shadow: 0 6px 20px rgba(18, 24, 30, .08);
    }
    body { background: #f5f7fb; font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; }
    .card-analytics { border-radius: var(--card-radius); box-shadow: var(--shadow); border: none; }
    .small-muted { font-size: .85rem; color: #6b7280; }
    .kpi { font-weight: 700; font-size: 1.25rem; }
    .chart-wrap { min-height: 320px; }
    .grid-gap { gap: 1rem; }
    .control-btn { border-radius: 8px; }
    .stat-pill { background: rgba(0,0,0,0.03); padding: 6px 10px; border-radius: 999px; font-weight:600; font-size: .85rem; }
    @media (max-width: 991px) {
      .chart-wrap { min-height: 260px; }
    }
  </style>
</head>

<body>
  <div class="container-fluid py-4">
    <?php if(session()->has('message')): ?>
  <div class="alert alert-info alert-dismissible fade show shadow-sm" 
       style="backdrop-filter: blur(8px); background: rgba(255,255,255,0.4); border-radius:12px;">
    <?= esc(session('message')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h3 class="mb-0">Overview</h3>
        <div class="small-muted">Live analytics & task summary</div>
      </div>

      <div class="d-flex gap-2 align-items-center">
        <a href="<?= site_url('dashboard/createtask') ?>" class="btn btn-primary control-btn">+ Add Task</a>
        <a href="http://project2.local/dashboard"  class="btn btn-outline-secondary control-btn">Refresh</a>
      </div>
    </div>

    <!-- TOP KPIs -->
    <div class="row g-3 mb-3">
      <div class="col-xl-3 col-sm-6">
        <div class="card card-analytics p-3">
          <div class="d-flex justify-content-between">
            <div>
              <div class="small-muted">Today Tasks</div>
              <div class="kpi"><?= esc(count($todayTasks)) ?></div>
            </div>
            <div>
              <a href="<?= site_url('dashboard/tasks/1') ?>" class="small-muted">View all →</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-sm-6">
        <div class="card card-analytics p-3">
          <div class="d-flex justify-content-between">
            <div>
              <div class="small-muted">Next 7 Days</div>
              <div class="kpi"><?= esc(count($nextWeekTasks)) ?></div>
            </div>
            <div>
              <a href="<?= site_url('dashboard/tasks/7') ?>" class="small-muted">View all →</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-sm-6">
        <div class="card card-analytics p-3">
          <div class="d-flex justify-content-between">
            <div>
              <div class="small-muted">Completed</div>
              <div class="kpi"><?= esc(count($completedTasks)) ?></div>
            </div>
            <div>
              <a href="<?= site_url('dashboard/tasks/10') ?>" class="small-muted">View all →</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-sm-6">
        <div class="card card-analytics p-3">
          <div class="d-flex justify-content-between">
            <div>
              <div class="small-muted">Overdue</div>
              <div class="kpi"><?= esc(count($overDueTasks)) ?></div>
            </div>
            <div>
              <a href="<?= site_url('dashboard/tasks/11') ?>" class="small-muted">View all →</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- MAIN CHART & RIGHT PANELS -->
    <div class="row g-3">
      <!-- Main analytics area -->
      <div class="col-xl-8">
        <div class="card card-analytics p-3">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
              <h5 class="mb-0">Activity — Tasks over time</h5>
              <div class="small-muted">Shows task creation/completion trend. Use date picker or export CSV.</div>
            </div>
            <div class="d-flex gap-2">
              <button id="downloadCsv" class="btn btn-sm btn-outline-secondary">Export CSV</button>
              <select id="rangeSelect" class="form-select form-select-sm" style="width:auto;">
                <option value="7">Last 7 days</option>
                <option value="30">Last 30 days</option>
                <option value="90">Last 90 days</option>
              </select>
            </div>
          </div>

          <div id="mainAreaChart" class="chart-wrap"></div>
        </div>
      </div>

      <!-- Right column : gauges + stacked bar -->
      <div class="col-xl-4">
        <div class="card card-analytics p-3 mb-3">
          <div class="d-flex justify-content-between">
            <div>
              <h6 class="mb-0">Overall Progress</h6>
              <div class="small-muted">All tasks completed %</div>
            </div>
            <div id="overallGauge" style="width:120px; height:120px;"></div>
          </div>
          <hr>
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="mb-0">Weekly Progress</h6>
              <div class="small-muted">This week's completion</div>
              <div class="mt-2"><span class="stat-pill"><?= esc($weeklyPercent) ?>%</span></div>
            </div>
            <div id="weeklyGauge" style="width:120px; height:120px;"></div>
          </div>
        </div>

        <div class="card card-analytics p-3">
          <h6 class="mb-2">Tasks Distribution</h6>
          <div id="stackedBar" class="chart-wrap" style="min-height:200px"></div>
        </div>
      </div>
    </div>

    <!-- SECOND ROW: Overdue list + small details -->
    <div class="row g-3 mt-3">
      <div class="col-lg-6">
        <div class="card card-analytics p-3">
          <div class="d-flex justify-content-between mb-2">
            <h6 class="mb-0">Overdue Tasks</h6>
            <a href="<?= site_url('tasks/overdue') ?>" class="small-muted">View all →</a>
          </div>
          <div>
            <?php if(empty($overDueTasks)): ?>
              <p class="text-muted small mb-0">No overdue tasks.</p>
            <?php else: ?>
              <?php foreach($overDueTasks as $task): ?>
                <div class="d-flex justify-content-between align-items-start py-2 border-bottom">
                  <div>
                    <strong><?= esc($task['title']) ?></strong>
                    <div class="small-muted"><?= esc($task['due_date']) ?></div>
                  </div>
                  <div class="text-danger small"><?= (isset($task['priority'])? esc($task['priority']): '—') ?></div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card card-analytics p-3">
          <h6 class="mb-0">Quick Insights</h6>
          <div class="small-muted mb-3">Auto-generated insights from current data</div>

          <ul class="list-unstyled mb-0">
            <li class="mb-2"><strong><?= esc(count($todayTasks)) ?></strong> tasks due today</li>
            <li class="mb-2"><strong><?= esc(count($nextWeekTasks)) ?></strong> tasks due in next 7 days</li>
            <li class="mb-2"><strong><?= esc(count($completedTasks)) ?></strong> completed recently</li>
            <li class="mb-2"><strong><?= esc(count($overDueTasks)) ?></strong> overdue tasks</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Safely injected PHP variables (production-safe escaping)
    const OVERALL_PERCENT = Number(<?= json_encode(intval($overAllPercent)) ?>);
    const WEEKLY_PERCENT  = Number(<?= json_encode(intval($weeklyPercent)) ?>);

    // short counts for stacked bar
    const COUNTS = {
      today: <?= json_encode(count($todayTasks)) ?>,
      next7: <?= json_encode(count($nextWeekTasks)) ?>,
      completed: <?= json_encode(count($completedTasks)) ?>,
      overdue: <?= json_encode(count($overDueTasks)) ?>
    };

    // --- Helper: generate last N days labels ---
    function lastNDates(n) {
      const res = [];
      const today = new Date();
      for (let i = n - 1; i >= 0; i--) {
        const d = new Date(today);
        d.setDate(today.getDate() - i);
        res.push(d.toISOString().slice(0,10));
      }
      return res;
    }

    // --- Try to fetch real analytics endpoint, fallback to sample ---
    async function fetchAnalytics(rangeDays = 7) {
      // attempt fetch to backend if you implement: /dashboard/analytics?days=7
      try {
        const resp = await fetch('<?= site_url('dashboard/analytics') ?>?days=' + rangeDays, { credentials: 'same-origin' });
        if (!resp.ok) throw new Error('no analytics endpoint');
        const json = await resp.json();
        // expected: { labels: [...], created: [...], completed: [...] }
        if (json && json.labels && json.created) return json;
        throw new Error('invalid analytics');
      } catch (err) {
        // build fallback data from available counts — not perfect but useful
        const labels = lastNDates(rangeDays);
        // fallback heuristics: spread today/next7/completed counts across last days
        const created = labels.map((_, idx) => {
          // heavier weight to recent days
          const weight = Math.max(1, Math.round((idx + 1) / Math.max(1, labels.length/3)));
          return Math.floor((COUNTS.today + COUNTS.next7) / Math.max(1, labels.length) * weight * 0.7);
        });
        const completed = labels.map((_, idx) => {
          const weight = Math.max(1, Math.round((labels.length - idx) / Math.max(1, labels.length/3)));
          return Math.floor(COUNTS.completed / Math.max(1, labels.length) * weight * 0.6);
        });
        return { labels, created, completed };
      }
    }

    // --- Render main area chart (created vs completed) ---
    let areaChart;
    async function renderMainArea(rangeDays = 7) {
      const analytics = await fetchAnalytics(rangeDays);
      const options = {
        chart: { type: 'area', height: 360, toolbar: { show: true, tools: { download: true, selection: true, zoom: true, pan: true, reset: true } }, zoom: { enabled: true } },
        series: [
          { name: 'Created', data: analytics.created },
          { name: 'Completed', data: analytics.completed }
        ],
        xaxis: { categories: analytics.labels, type: 'category', tickPlacement: 'on' },
        stroke: { width: [2, 2], curve: 'smooth' },
        legend: { position: 'top' },
        tooltip: { shared: true, intersect: false },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.6, opacityTo: 0.05 } },
        markers: { size: 4, hover: { size: 6 } },
      };

      if (areaChart) areaChart.updateOptions(options);
      else {
        areaChart = new ApexCharts(document.querySelector('#mainAreaChart'), options);
        areaChart.render();
      }
    }

    // --- Radial gauges ---
    new ApexCharts(document.querySelector('#overallGauge'), {
      chart: { height: 120, type: 'radialBar' },
      series: [OVERALL_PERCENT],
      colors: ['#16a34a'],
      plotOptions: {
        radialBar: {
          hollow: { size: '55%' },
          dataLabels: { name: { show: false }, value: { fontSize: '20px', formatter: v => v + '%' } }
        }
      },
      labels: ['Overall']
    }).render();

    new ApexCharts(document.querySelector('#weeklyGauge'), {
      chart: { height: 120, type: 'radialBar' },
      series: [WEEKLY_PERCENT],
      colors: ['#0ea5e9'],
      plotOptions: {
        radialBar: {
          hollow: { size: '55%' },
          dataLabels: { name: { show: false }, value: { fontSize: '20px', formatter: v => v + '%' } }
        }
      },
      labels: ['Weekly']
    }).render();

    // --- Stacked bar for distribution ---
    const stackedOptions = {
      chart: { type: 'bar', height: 220, stacked: true },
      series: [
        { name: 'Pending/Today', data: [COUNTS.today] },
        { name: 'Next 7', data: [COUNTS.next7] },
        { name: 'Completed', data: [COUNTS.completed] },
        { name: 'Overdue', data: [COUNTS.overdue] }
      ],
      plotOptions: { bar: { horizontal: false, columnWidth: '60%' } },
      xaxis: { categories: ['Tasks'] },
      legend: { position: 'bottom' },
      tooltip: { y: { formatter: v => v + ' tasks' } }
    };
    new ApexCharts(document.querySelector('#stackedBar'), stackedOptions).render();

    // initial render
    renderMainArea(7);

    // controls
    document.querySelector('#rangeSelect').addEventListener('change', function(){
      const days = parseInt(this.value, 10) || 7;
      renderMainArea(days);
    });

    document.querySelector('#refreshBtn').addEventListener('click', () => {
      renderMainArea(parseInt(document.querySelector('#rangeSelect').value, 10) || 7);
    });

    // Export CSV (simple client-side from current analytics)
    document.querySelector('#downloadCsv').addEventListener('click', async () => {
      const days = parseInt(document.querySelector('#rangeSelect').value, 10) || 7;
      const data = await fetchAnalytics(days);
      // build CSV
      const rows = [['date','created','completed']];
      for (let i=0;i<data.labels.length;i++){
        rows.push([data.labels[i], data.created[i]||0, data.completed[i]||0]);
      }
      const csv = rows.map(r => r.join(',')).join('\n');
      const blob = new Blob([csv], { type: 'text/csv' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'analytics-'+(new Date()).toISOString().slice(0,10)+'.csv';
      document.body.appendChild(a);
      a.click();
      a.remove();
      URL.revokeObjectURL(url);
    });
  </script>











</body>
</html>

<?= $this->endSection() ?>
