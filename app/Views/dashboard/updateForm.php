<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .update-card {
        max-width: 650px;
        margin: auto;
        border-radius: 18px;
        padding: 30px;
        background: #ffffff;
        box-shadow: 0 5px 20px rgba(0,0,0,0.12);
    }
    .form-label {
        font-weight: 600;
        font-size: 15px;
    }
    .form-control {
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 15px;
    }
    .btn-update {
        padding: 12px 22px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 12px;
    }
</style>

<div class="container py-5">

    <!-- PAGE HEADER -->
    <h2 class="mb-4 fw-bold text-center text-primary">Update Profile</h2>

    <?php if(session()->get('message')): ?>
        <div class="alert alert-info text-center fw-semibold">
            <?= session()->get('message') ?>
        </div>
    <?php endif; ?>

    <!-- MAIN CARD -->
    <div class="update-card">

        <form action="<?= site_url('dashboard/update-profile') ?>" method="POST">

            <!-- NAME -->
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input 
                    type="text" 
                    class="form-control" 
                    name="name" 
                    placeholder="Enter your name"
                    required
                >
            </div>

            <!-- BIO -->
            <div class="mb-3">
                <label class="form-label">Bio</label>
                <textarea 
                    class="form-control" 
                    name="bio"
                    rows="4" 
                    placeholder="Write something about yourself"
                    required
                ></textarea>
            </div>

            <hr class="my-4">

            <!-- PASSWORD UPDATE SECTION -->
            <h5 class="fw-bold text-secondary mb-3">Change Password</h5>

            <div class="row">

                <!-- NEW PASSWORD -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">New Password</label>
                    <input 
                        type="password" 
                        class="form-control" 
                        name="new_password" 
                        placeholder="Enter new password"
                    >
                </div>

                <!-- CONFIRM NEW PASSWORD -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input 
                        type="password" 
                        class="form-control" 
                        name="confirm_password" 
                        placeholder="Re-enter new password"
                    >
                </div>

            </div>

            <!-- SUBMIT -->
            <div class="text-center mt-4">
                <button class="btn btn-primary btn-update" type="submit">
                    Update Profile
                </button>
            </div>

        </form>

    </div>
</div>

<?= $this->endSection() ?>
