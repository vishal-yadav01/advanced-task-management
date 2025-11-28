<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<!-- HERE ALL TASK oF ONE VEIRTY AFTER  1, 10 11  -->
<link rel="stylesheet" 
href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<link rel="stylesheet" 
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.table-container {
    background: #ffffff;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    animation: fadeIn 0.6s ease;
}

.filter-box {
    background: #f7f8fc;
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 18px;
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.filter-box select,
.filter-box input {
    width: 230px;
    border-radius: 7px;
    padding: 8px;
}

/* Animation */
@keyframes fadeIn {
    0% { opacity:0; transform: translateY(20px); }
    100% { opacity:1; transform: translateY(0); }
}

/* BADGE COLORS */
.badge-high{background:#dc3545!important;}
.badge-medium{background:#ffc107!important;color:black!important;}
.badge-low{background:#198754!important;}

.badge-pending{background:#6c757d!important;}
.badge-done{background:#28a745!important;}
.badge-overdue{background:#dc3545!important;}

/* Table Hover Glow */
.table-hover tbody tr:hover {
    background: #eef3ff !important;
    transition: 0.25s ease;
}

/* Empty Row Message */
.empty-row {
    text-align: center;
    padding: 40px;
    font-size: 18px;
    color: #777;
    font-weight: 500;
}

/* Glass-style toast (slightly transparent) */
.toast.glass {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(6px);
    border-radius: 12px;
}
</style>

<div class="container mt-4">

<div class="table-container">

    <h3 class="mb-3">
        <i class="fa-solid fa-list-check me-2"></i> Advanced Tasks List
    </h3>

    <!-- FILTERS (Title, Priority, Status Only) -->
    <div class="filter-box">

        <input type="text" id="searchTitle"
               placeholder="Search by Title..."
               class="form-control" />

        <select id="priorityFilter" class="form-select">
            <option value="">Filter Priority</option>
            <option value="high">High</option>
            <option value="medium">Medium</option>
            <option value="low">Low</option>
        </select>

        <select id="statusFilter" class="form-select">
            <option value="">Filter Status</option>
            <option value="pending">Pending</option>
            <option value="done">Done</option>
            <option value="overdue">Overdue</option>
        </select>

    </div>


    <table id="taskTable" class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th style="width:50px;">#</th>
                <th style="width:200px;">Title</th>
                <th style="width:120px;">Priority</th>
                <th style="width:120px;">Status</th>
                <th style="width:150px;">Due Date</th>
                <th style="width:150px;">Created At</th>
                <?php if ($actions): ?><th style="width:150px;">Actions</th><?php endif; ?>
            </tr>
        </thead>

        <tbody>
            <?php if (empty($tasks)): ?>
                <tr>
                    <td colspan="<?= $actions ? 7 : 6 ?>" class="empty-row">
                        <i class="fa fa-folder-open fa-2x mb-2"></i><br>
                        No tasks found
                    </td>
                </tr>
            <?php else: ?>

            <?php $i=1; foreach($tasks as $t): ?>
                <tr>
                    <td><?= $i++; ?></td>

                    <td><?= esc($t['title']); ?></td>

                    <!-- important: add data-priority attribute with raw value for reliable filtering -->
                    <td data-priority="<?= esc($t['priority']); ?>">
                        <span class="badge 
                            <?= $t['priority']=='high'?'badge-high':'' ?>
                            <?= $t['priority']=='medium'?'badge-medium':'' ?>
                            <?= $t['priority']=='low'?'badge-low':'' ?>">
                            <?= ucfirst($t['priority']); ?>
                        </span>
                    </td>

                    <!-- important: add data-status attribute with raw value for reliable filtering -->
                    <td data-status="<?= esc($t['status']); ?>">
                        <span class="badge
                            <?= $t['status']=='pending'?'badge-pending':'' ?>
                            <?= $t['status']=='done'?'badge-done':'' ?>
                            <?= $t['status']=='overdue'?'badge-overdue':'' ?>">
                            <?= ucfirst($t['status']); ?>
                        </span>
                    </td>

                    <td><?= date('d M Y', strtotime($t['due_date'])); ?></td>
                    <td><?= date('d M Y', strtotime($t['created_at'])); ?></td>

                    <?php if ($actions): ?>
                    <td>
                        <a href="<?= site_url("dashboard/tasks/view/".$t['id']) ?>" 
                           class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>

                        <a href="<?= site_url("dashboard/tasks/edit/".$t['id']) ?>" 
                           class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>

                        <!-- remove confirm(); use btn with data-id so JS handles redirect -->
                        <a href="javascript:void(0)" 
                           class="btn btn-sm btn-danger delete-btn"
                           data-id="<?= $t['id'] ?>"><i class="fa fa-trash"></i></a>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>

            <?php endif; ?>
        </tbody>
    </table>

</div>
</div>

<!-- Toast markup (glass style) -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:1080;">
    <div id="deleteToast" class="toast align-items-center text-white glass border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-bold text-white">
                Task deleted successfully!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- jQuery + DataTables (jQuery version) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
let table;

$(document).ready(function() {

    // Initialize DataTable (jQuery version)
    table = $('#taskTable').DataTable({
        paging: true,
        pageLength: 10,
        ordering: true,
        responsive: true,
        // keep markup as is; we'll use custom filtering to match attributes
        columnDefs: [
            { orderable: false, targets: <?= $actions ? '[6]' : '[]' ?> }
        ]
    });

    // Custom filter: uses data attributes for exact matching and title for substring match
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex, rowData, counter) {
        // Grab current filter values
        const titleFilter = $('#searchTitle').val().trim().toLowerCase();
        const priorityFilter = $('#priorityFilter').val();
        const statusFilter = $('#statusFilter').val();

        // Get the row node to read data-priority/data-status attrs
        const rowNode = table.row(dataIndex).node();
        if (!rowNode) return true; // safety

        // Title (column index 1)
        const titleText = $('td', rowNode).eq(1).text().trim().toLowerCase();

        // Priority from data attribute (column index 2)
        const pr = $('td', rowNode).eq(2).data('priority') ? String($('td', rowNode).eq(2).data('priority')).toLowerCase() : '';

        // Status from data attribute (column index 3)
        const st = $('td', rowNode).eq(3).data('status') ? String($('td', rowNode).eq(3).data('status')).toLowerCase() : '';

        // Title match (if provided)
        if (titleFilter) {
            if (titleText.indexOf(titleFilter) === -1) {
                return false;
            }
        }

        // Priority match (if provided)
        if (priorityFilter) {
            if (pr !== priorityFilter.toLowerCase()) return false;
        }

        // Status match (if provided)
        if (statusFilter) {
            if (st !== statusFilter.toLowerCase()) return false;
        }

        return true;
    });

    // Input handlers — redraw table to apply custom filter
    $('#searchTitle').on('keyup change', function() {
        table.draw();
    });

    $('#priorityFilter, #statusFilter').on('change', function() {
        table.draw();
    });

    // Delete button behavior: redirect to delete route (server should set flash and redirect back)
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        if (!id) return;
        // Direct redirect to server-side delete URL (user previously used link to delete)
        window.location.href = "<?= site_url('dashboard/tasks/delete/') ?>" + id;
    });

    // Show toast if session flash exists (server must set flashdata 'task_deleted' after delete)
    <?php if(session()->getFlashdata('task_deleted')): ?>
        (function(){
            var toastEl = document.getElementById('deleteToast');
            if (toastEl) {
                var bsToast = bootstrap.Toast.getOrCreateInstance(toastEl);
                bsToast.show();
            }
        })();
    <?php endif; ?>

});
</script>

<?= $this->endSection() ?>
