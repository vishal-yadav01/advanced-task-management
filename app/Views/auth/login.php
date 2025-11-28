<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(-45deg, #ff6a00, #ee0979, #6a11cb, #2575fc);
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite;
        }
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .auth-container {
            min-height: 100vh;
        }
        .auth-card {
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            opacity: 0;
            transform: translateY(40px) scale(0.97);
            animation: cardEnter 0.9s ease forwards;
            animation-delay: .3s;
            backdrop-filter: blur(12px);
            background: rgba(255,255,255,0.75);
            padding: 40px;
        }
        @keyframes cardEnter {
            0% { opacity: 0; transform: translateY(40px) scale(0.97); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .form-control:focus {
            box-shadow: 0 0 10px rgba(255, 102, 0, 0.5);
            border-color: #ff6600;
        }
        .btn-primary {
            background: #ff6a00;
            border: none;
            transition: .3s;
        }
        .btn-primary:hover {
            background: #e65c00;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        .title-text{
            font-weight: 700;
            color:#34495e;
        }
        .auth-image {
            background: url('https://images.unsplash.com/photo-1604079620104-6d1d7a6fca32?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Mnx8bG9naW58ZW58MHx8MHx8&ixlib=rb-4.0.3&q=80&w=1080') center/cover no-repeat;
            border-top-left-radius: 20px;
            border-bottom-left-radius: 20px;
            min-height: 100%;
        }
    </style>
</head>
<body>
    <div class="container-fluid auth-container d-flex align-items-center">
        <div class="row w-100">
            <div class="col-md-6 d-none d-md-block auth-image"></div>
            <div class="col-md-6 d-flex justify-content-center align-items-center">
                <div class="auth-card w-75">
                    <h3 class="text-center mb-4 title-text">Welcome Back</h3>

                    <div class="alert alert-danger d-none" id="errorBox"></div>
                    <div class="alert alert-success d-none" id="successBox"></div>

                    <form id="loginForm">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" id="email" class="form-control" placeholder="Enter your email" required />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" id="password" class="form-control" placeholder="Enter password" required />
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>

                    <p class="text-center mt-3">Don't have an account? <a href="<?= site_url('signup') ?>">Sign up</a></p>
                     <p class="text-center mt-3">Forget Password <a href="<?= site_url('forgetpassword') ?>">forgetPassword</a></p>

                </div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById("loginForm");
        form.addEventListener("submit", function(e) {
            e.preventDefault();

            const xhr = new XMLHttpRequest();
            xhr.open("POST", "<?= site_url('login') ?>", true);
            xhr.setRequestHeader("Content-Type", "application/json");

            const payload = JSON.stringify({
                email: document.getElementById("email").value,
                password: document.getElementById("password").value
            });

            xhr.onreadystatechange = function() {
                if(xhr.readyState === XMLHttpRequest.DONE) {
                    let data;
                    try {
                        data = JSON.parse(xhr.responseText);
                    } catch(e) {
                        document.getElementById("errorBox").innerText = "Invalid server response";
                        document.getElementById("errorBox").classList.remove("d-none");
                        return;
                    }

                    if(data.status === 1){
                        document.getElementById("successBox").innerText = data.message;
                        document.getElementById("successBox").classList.remove("d-none");
                        setTimeout(()=>{
                            window.location.href = data.redirect;
                        }, 1000);
                    } else {
                        document.getElementById("errorBox").innerText = data.message;
                        document.getElementById("errorBox").classList.remove("d-none");
                    }
                }
            };

            xhr.send(payload);
        });
    </script>
</body>
</html>
