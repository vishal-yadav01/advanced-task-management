<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="bg-light py-5">

<div class="container">

    <!-- Page Title -->
    <div class="text-center mb-4">
        <h2 class="fw-bold">Manage Sub Tasks</h2>
        <p class="text-muted">Task: <strong><?= esc($task['title']); ?></strong></p>
    </div>

    <!-- Create SubTask Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="card-title mb-3">Add New Sub Task</h5>

            <div class="mb-3">
                <label class="form-label">Sub Task Title</label>
                <input type="text" id="subTaskTitle" class="form-control" placeholder="Enter sub task title">
            </div>

            <button onclick="createSubTask()" class="btn btn-primary w-100">
                + Add Sub Task
            </button>

        </div>
    </div>

    <!-- Existing SubTasks List -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">All Sub Tasks</h5>

            <?php if(count($allSubTasks) > 0): ?>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($allSubTasks as $index => $sub): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= esc($sub['title']); ?></td>
                            <td>
                                <?php if ($sub['is_completed'] == 1): ?>
                                    <span class="badge bg-success">Completed</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($sub['created_at']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted">No subtasks found.</p>
            <?php endif; ?>
        </div>
    </div>

</div>

</div>

<!-- XHR Script -->
<script>
function createSubTask() {

    const title = document.getElementById("subTaskTitle").value.trim();

    if (title === "") {
        alert("Please enter a sub task title.");
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "<?= site_url('dashboard/createsubtask'); ?>", true);
    xhr.setRequestHeader("Content-Type", "application/json");

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {

            let res;

            try {
                res = JSON.parse(xhr.responseText);
            } catch (e) {
                console.error("Invalid JSON:", xhr.responseText);
                alert("Unexpected server error.");
                return;
            }

            if (res.status === 1) {
                window.location.href = res.redirect;
            } else {
                alert("Error: " + (res.message || "Failed"));
            }
        }
    };

    const data = JSON.stringify({ title: title });

    xhr.send(data);
}
</script>

<?= $this->endSection() ?>
