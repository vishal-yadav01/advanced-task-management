<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #eef3fa;
        }
        .password-card {
            max-width: 450px;
            margin: 80px auto;
            padding: 35px;
            border-radius: 18px;
            background: white;
            box-shadow: 0 5px 25px rgba(0,0,0,0.12);
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
        }
        .btn-success {
            border-radius: 12px;
            padding: 12px;
            width: 100%;
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="password-card">

    <h3 class="text-center text-success fw-bold mb-3">Create New Password</h3>

    <?php if(session()->get('message')): ?>
        <div class="alert alert-info text-center fw-semibold">
            <?= session()->get('message') ?>
        </div>
    <?php endif; ?>

    <form id="passwordForm" action="<?= site_url('new-password') ?>" method="POST">

        <div class="mb-3">
            <label class="form-label fw-semibold">New Password</label>
            <input 
                type="password" 
                name="password" 
                id="password"
                class="form-control" 
                placeholder="Enter new password" 
                required
            >
        </div>

        <!-- 🔥 Re-enter password -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Re-enter Password</label>
            <input 
                type="password" 
                id="repassword"
                class="form-control" 
                placeholder="Re-enter new password" 
                required
            >
            <small id="errorMsg" class="text-danger fw-semibold d-none">Passwords do not match</small>
        </div>

        <button type="submit" id="btnSubmit" class="btn btn-success">
            Change Password
        </button>

    </form>

</div>

<script>
    const form = document.getElementById('passwordForm');
    const pass = document.getElementById('password');
    const repass = document.getElementById('repassword');
    const errorMsg = document.getElementById('errorMsg');
    const btn = document.getElementById('btnSubmit');

    form.addEventListener('submit', function(e) {
        if (pass.value !== repass.value) {
            e.preventDefault();
            errorMsg.classList.remove('d-none');
            return;
        }

        // 🔥 Loader on button
        btn.innerHTML = "Please wait...";
        btn.disabled = true;
    });
</script>

</body>
</html>
