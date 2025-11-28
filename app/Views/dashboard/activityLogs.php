<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">

<style>
    body {
        background: #f5f7fb;
    }

    .modern-card {
        border-radius: 18px;
        padding: 25px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    table.dataTable tbody tr {
        transition: 0.2s ease-in-out;
    }

    table.dataTable tbody tr:hover {
        background: #eef4ff !important;
        transform: scale(1.01);
    }

    th {
        font-weight: 700 !important;
        color: #4a4a4a !important;
        letter-spacing: 0.5px;
    }

    td {
        padding-top: 14px !important;
        padding-bottom: 14px !important;
        font-size: 15px;
    }

    .heading-title {
        font-size: 32px;
        font-weight: 800;
        color: #344767;
        margin-bottom: 25px;
        letter-spacing: -1px;
    }
</style>

<div class="container py-5">

    <div class="heading-title text-center">
        System Activity Logs
    </div>

    <div class="modern-card">

        <table id="logsTable" class="table table-striped table-hover table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Action</th>
                    <th>User Agent</th>
                    <th>IP Address</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= esc($log['id']) ?></td>
                        <td><?= esc($log['action']) ?></td>
                        <td><?= esc($log['user_agent']) ?></td>
                        <td><?= esc($log['ip']) ?></td>
                        <td><?= esc($log['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    new DataTable('#logsTable', {
        paging: true,
        searching: true,
        ordering: true,
        responsive: true,
        language: {
            search: "Search Logs:",
            lengthMenu: "Show _MENU_ entries",
            paginate: {
                previous: "‹",
                next: "›"
            }
        }
    });
</script>

<?= $this->endSection() ?>
