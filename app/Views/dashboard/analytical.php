<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<style>
    body {
        background: #f4f6f9;
    }

    .analytic-card {
        border-radius: 20px;
        padding: 25px;
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        transition: .2s;
    }
    .analytic-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }

    .stat-value {
        font-size: 40px;
        font-weight: 800;
        color: #2d2d2d;
    }
    .stat-label {
        margin-top: -6px;
        font-size: 15px;
        font-weight: 500;
        color: #888;
    }

    .chart-card {
        border-radius: 20px;
        padding: 25px;
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(0,0,0,0.07);
    }

    .page-title {
        font-weight: 700;
        font-size: 32px;
        margin-bottom: 25px;
    }
</style>

<div class="container-fluid p-4">

    <h2 class="page-title text-center">Task Analytics Dashboard</h2>

    <!-- SINGLE ROW — 4 STATS -->
    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="analytic-card text-center">
                <div class="stat-value text-primary"><?= count($all) ?></div>
                <div class="stat-label">Total Tasks</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="analytic-card text-center">
                <div class="stat-value text-success"><?= count($completed) ?></div>
                <div class="stat-label">Completed</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="analytic-card text-center">
                <div class="stat-value text-warning"><?= count($progress) ?></div>
                <div class="stat-label">In Progress</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="analytic-card text-center">
                <div class="stat-value text-danger"><?= count($overdue) ?></div>
                <div class="stat-label">Overdue</div>
            </div>
        </div>

    </div>

    <!-- CHARTS ROW -->
    <div class="row g-4">

        <!-- PIE CHART -->
        <div class="col-md-6">
            <div class="chart-card">
                <h5 class="fw-bold mb-3">Task Distribution</h5>
                <canvas id="pieChart" height="150"></canvas>
            </div>
        </div>

        <!-- BAR CHART -->
        <div class="col-md-6">
            <div class="chart-card">
                <h5 class="fw-bold mb-3">Task Summary</h5>
                <canvas id="barChart" height="150"></canvas>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const all = <?= count($all) ?>;
    const completed = <?= count($completed) ?>;
    const progress = <?= count($progress) ?>;
    const overdue = <?= count($overdue) ?>;

    // PIE chart
    new Chart(document.getElementById('pieChart'), {
        type: 'pie',
        data: {
            labels: ["Completed", "In Progress", "Overdue"],
            datasets: [{
                data: [completed, progress, overdue],
                backgroundColor: ["#28a745", "#ffc107", "#dc3545"]
            }]
        }
    });

    // BAR chart
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: ["Total Tasks", "Completed", "In Progress", "Overdue"],
            datasets: [{
                data: [all, completed, progress, overdue],
                backgroundColor: ["#0d6efd", "#28a745", "#ffc107", "#dc3545"]
            }]
        }
    });
</script>

<?= $this->endSection() ?>
