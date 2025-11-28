<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">

    <!-- MAIN TASK INFO -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h4><?= esc($task['title']) ?></h4>
        </div>

        <div class="card-body">

            <!-- ROW 1 -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Description:</strong> <?= esc($task['description']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Status:</strong> 
                        <span class="badge 
                            <?php
                                if ($task['status'] === 'overdue') echo 'bg-danger';
                                elseif ($task['status'] === 'done') echo 'bg-success';
                                else echo 'bg-info';
                            ?>" 
                            id="statusBadge">
                            <?= strtoupper(esc($task['status'])) ?>
                        </span>
                    </p>
                </div>
            </div>

            <!-- ROW 2 -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Created At:</strong> <?= esc($task['created_at']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Time Passed:</strong> <span id="liveTime"></span></p>
                </div>
            </div>

            <!-- ROW 3 -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Time Remaining:</strong> 
                        <span id="reverseTimer" class="fw-bold text-primary"></span>
                    </p>
                </div>
                <div class="col-md-6">
                    <p><strong>Progress:</strong> <?= $taskProgressPercent ?>%</p>
                </div>
            </div>

            <!-- PROGRESS BAR -->
            <div class="progress mb-3">
                <div id="progressBar"
                     class="progress-bar bg-success"
                     role="progressbar"
                     style="width: <?= $taskProgressPercent ?>%;">
                </div>
            </div>

        </div>
    </div>

    <!-- SUB TASK LIST -->
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5>Subtasks</h5>
        </div>

        <div class="card-body">

            <?php if(count($allSubTasks) === 0): ?>
                <p>No subtasks added.</p>
            <?php else: ?>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Subtask</th>
                        <th>Status</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($allSubTasks as $s): ?>
                        <tr>
                            <td><?= esc($s['title']) ?></td>

                            <td>
                                <?php if($s['is_completed']): ?>
                                    <span class="badge bg-success">COMPLETED</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">PENDING</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if(!$s['is_completed']): ?>
                                    <form action="<?= site_url('dashboard/tasks/subdone') ?>" method="POST">
                                        <input type="hidden" name="subTaskId" value="<?= $s['id'] ?>">
                                        <input type="hidden" name="taskId" value="<?= $s['task_id'] ?>">
                                        <button class="btn btn-sm btn-success">Mark Complete</button>
                                    </form>
                                <?php else: ?>
                                    <i class="text-success">✔ Done</i>
                                <?php endif; ?>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php endif; ?>
        </div>
    </div>

</div>


<!-- ------------------ JAVASCRIPT: LIVE TIMER + COUNTDOWN ------------------ -->
<script>
let createdAt = "<?= $task['created_at'] ?>";
let dueTime = "<?= $task['due_date'] ?>";

// Count Up
let startTime = new Date(createdAt).getTime();

function updateTime() {
    let now = Date.now();
    let diff = now - startTime;

    let hrs = Math.floor(diff / 3600000);
    let mins = Math.floor((diff % 3600000) / 60000);
    let secs = Math.floor((diff % 60000) / 1000);

    document.getElementById('liveTime').innerHTML =
        hrs + "h : " + mins + "m : " + secs + "s";
}
let upInterval = setInterval(updateTime, 1000);
updateTime();

// Countdown
let dueDateMs = new Date(dueTime).getTime();
let apiCalled = false; // global flag

function reverseStopwatch() {
    let now = Date.now();
    let diff = dueDateMs - now;

    if (diff <= 0) {

        document.getElementById('reverseTimer').innerHTML =
            "<span class='text-danger fw-bold'>00h : 00m : 00s (Overdue)</span>";

        // Stop both timers
        clearInterval(upInterval);
        clearInterval(downInterval);

        // Call API only once
        if (!apiCalled) {
            apiCalled = true;

            fetch("<?= site_url('overduetaskapi') ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "taskId=<?= $task['id'] ?>"
            })
            .then(r => r.text())
            .then(d => {
                console.log("Overdue API:", d);

                // Update badge dynamically
                let badge = document.getElementById('statusBadge');
                badge.className = "badge bg-danger";
                badge.innerHTML = "OVERDUE";
            })
            .catch(err => console.error("API Error:", err));
        }

        return;
    }

    let hrs = Math.floor(diff / 3600000);
    let mins = Math.floor((diff % 3600000) / 60000);
    let secs = Math.floor((diff % 60000) / 1000);

    document.getElementById('reverseTimer').innerHTML =
        `${hrs}h : ${mins}m : ${secs}s`;
}

let downInterval = setInterval(reverseStopwatch, 1000);
reverseStopwatch();

// STOP TIMERS WHEN PROGRESS = 100%
let progress = <?= $taskProgressPercent ?>;
if (progress >= 100) {
    clearInterval(upInterval);
    clearInterval(downInterval);
    document.getElementById('liveTime').innerHTML = "Completed";
    document.getElementById('reverseTimer').innerHTML = "Completed";
}
</script>

<?= $this->endSection() ?>

