<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<div class="container mt-4">

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('message')): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('message')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="fa fa-edit me-2"></i>Edit Task
            </h4>
        </div>

        <div class="card-body">

            <form action="<?= site_url('dashboard/tasks/edit/' . $task['id']); ?>" method="POST"
                  class="needs-validation" novalidate>

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Title</label>
                    <input type="text" name="title"
                           value="<?= esc($task['title']) ?>"
                           class="form-control" required>
                    <div class="invalid-feedback">Title is required.</div>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" rows="4" class="form-control"
                              required><?= esc($task['description']) ?></textarea>
                    <div class="invalid-feedback">Description is required.</div>
                </div>

                <!-- Priority -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Priority</label>
                    <select name="priority" class="form-select" required>
                        <option value="low"    <?= $task['priority']=='low' ? 'selected' : '' ?>>Low</option>
                        <option value="medium" <?= $task['priority']=='medium' ? 'selected' : '' ?>>Medium</option>
                        <option value="high"   <?= $task['priority']=='high' ? 'selected' : '' ?>>High</option>
                    </select>
                    <div class="invalid-feedback">Please select a priority.</div>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="<?= site_url('dashboard/tasks/1'); ?>" class="btn btn-secondary">
                        <i class="fa fa-arrow-left me-2"></i>Back
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save me-2"></i>Update Task
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Basic client-side validation -->
<script>
(() => {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>

<?= $this->endSection() ?>
