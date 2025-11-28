
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f2f6fc;
        }
        .otp-card {
            max-width: 450px;
            margin: 80px auto;
            padding: 35px;
            border-radius: 18px;
            background: white;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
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

    <h3 class="text-center text-primary fw-bold mb-3">Verify OTP</h3>

    <?php if(session()->get('message')): ?>
        <div class="alert alert-info text-center fw-semibold">
            <?= session()->get('message') ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('verifyOtp') ?>" method="POST">

        <div class="mb-3">
            <label class="form-label fw-semibold">Enter OTP</label>
            <input 
                type="number" 
                name="otp" 
                class="form-control" 
                placeholder="Enter 6-digit OTP"
                required
            >
        </div>

        <button class="btn btn-primary" type="submit">
            Verify OTP
        </button>

    </form>

</div>

</body>
</html>
