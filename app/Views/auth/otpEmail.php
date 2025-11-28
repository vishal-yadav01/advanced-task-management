<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f2f6fc;
        }
        .otp-card {
            max-width: 450px;
            margin: 70px auto;
            padding: 35px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
        }
        .btn-primary {
            border-radius: 12px;
            padding: 12px;
            width: 100%;
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="otp-card">

    <h3 class="text-center mb-4 fw-bold text-primary">Forgot Password</h3>

    <?php if(session()->get('message')): ?>
        <div class="alert alert-info text-center fw-semibold">
            <?= session()->get('message') ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('forgetpassword') ?>" method="POST">

        <div class="mb-3">
            <label class="form-label fw-semibold">Enter Email</label>
            <input 
                type="email" 
                class="form-control" 
                name="email"
                placeholder="Enter your registered email"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Send OTP
        </button>

    </form>

</div>

</body>
</html>
