<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container py-4">

    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-dark text-white py-3 rounded-top-4">
            <h4 class="mb-0">
                <i class="fa-solid fa-list-check me-2"></i>Create New Task
            </h4>
        </div>

        <div class="card-body p-4">

            <div id="msg"></div>

            <form id="createTaskForm" class="row gy-4 gx-4">

                <!-- Title -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Title</label>
                    <input type="text" name="title" class="form-control modern-field" required>
                </div>

                <!-- Description -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" rows="1" class="form-control modern-field"></textarea>
                </div>

                <!-- Priority -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Priority</label>
                    <select name="priority" class="form-select modern-field">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>

                <!-- Due Date -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Due Date</label>
                    <input type="datetime-local" name="due_date" class="form-control modern-field"
                           required min="<?= date('Y-m-d\TH:i') ?>">
                </div>

                <!-- Reminder -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Reminder Time</label>
                    <input type="datetime-local" name="reminder_time" class="form-control modern-field"
                           min="<?= date('Y-m-d\TH:i') ?>">
                </div>

                <!-- Recurring -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Recurring</label>
                    <select name="recurring_type" class="form-select modern-field">
                        <option value="">None</option>
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly">Monthly</option>
                    </select>
                </div>

                <!-- FILE SELECT + PREVIEW -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Select File (Preview only)</label>
                    <input type="file" class="form-control modern-field" id="fileInput">
                </div>

                <div class="col-md-8 d-flex align-items-center">
                    <div id="filePreviewBox"
                         class="p-3 border rounded-3 w-100 text-center"
                         style="display:none; background:#f8f9fa;">
                        
                        <p class="fw-bold">Preview:</p>

                        <!-- Image Preview -->
                        <img id="imagePreview"
                             style="max-width:200px; display:none;"
                             class="rounded mb-3">

                        <!-- File Info -->
                        <div id="fileInfo" class="text-muted small"></div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="col-12 text-end mt-3">
                    <button type="submit" class="btn btn-primary px-5 py-2">
                        <i class="fa-solid fa-check me-2"></i>Create Task
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- MODERN INPUT STYLE -->
<style>
    .modern-field {
        border-radius: 12px !important;
        padding: 10px 14px !important;
        font-size: 15px;
        border: 1px solid #d0d0d0 !important;
        transition: 0.25s;
    }

    .modern-field:focus {
        border-color: #0d6efd !important;
        box-shadow: 0 0 6px rgba(13,110,253,0.3) !important;
    }
</style>

<!-- ---------------- AJAX ---------------- -->
<script>
document.getElementById('createTaskForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    const xhr = new XMLHttpRequest();
    xhr.open('POST', "<?= site_url('dashboard/createtask') ?>", true);

    xhr.onload = function() {
        let res = JSON.parse(this.response);

        if (res.status) {
            window.location.href = res.redirect;
        } else {
            document.getElementById('msg').innerHTML =
                `<div class="alert alert-danger">${res.message}</div>`;
        }
    };

    xhr.send(formData);
});
</script>

<!-- ---------------- FILE PREVIEW (NO BACKEND) ---------------- -->
<script>
document.getElementById('fileInput').addEventListener('change', function() {

    let file = this.files[0];
    if (!file) return;

    let previewBox = document.getElementById('filePreviewBox');
    let img = document.getElementById('imagePreview');
    let info = document.getElementById('fileInfo');

    previewBox.style.display = "block";

    if (file.type.startsWith('image/')) {
        img.style.display = "block";
        img.src = URL.createObjectURL(file);
        info.innerHTML = "";
    } else {
        img.style.display = "none";
        info.innerHTML =
            `<strong>File:</strong> ${file.name}<br>
             <strong>Size:</strong> ${(file.size / 1024).toFixed(1)} KB`;
    }
});
</script>

<?= $this->endSection() ?>
