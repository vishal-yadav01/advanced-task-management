<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: #f2f4f7;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
        }
        .btn {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }
        .title-text{
            font-weight: 700;
            color:#34495e;
        }
    </style>
    <style>
        /* Existing styles remain */

        /* 🔥 Advanced full-page animated gradient background */
        body {
            background: linear-gradient(-45deg, #4158d0, #c850c0, #ffcc70, #00c9a7);
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite;
        }
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ✨ Card entrance animation */
        .card {
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            opacity: 0;
            transform: translateY(40px) scale(0.97);
            animation: cardEnter 0.9s ease forwards;
            animation-delay: .3s;
            backdrop-filter: blur(12px);
            background: rgba(255,255,255,0.75);
        }
        @keyframes cardEnter {
            0% { opacity: 0; transform: translateY(40px) scale(0.97); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* 💫 Input focus glow */
        .form-control:focus {
            box-shadow: 0 0 10px rgba(0, 153, 255, 0.5);
            border-color: #0099ff;
        }

        /* 🚀 Button hover effect */
        .btn-primary {
            background: #4158d0;
            border: none;
            transition: .3s;
        }
        .btn-primary:hover {
            background: #2d3fa8;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        /* 🌟 Page fade-in */
        .page-wrapper {
            animation: fadeIn .8s ease forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
        <div class="col-md-5">
            <div class="card p-4">
                <h3 class="text-center mb-4 title-text">Create Your Account</h3>

                <div class="alert alert-danger d-none" id="errorBox"></div>
                <div class="alert alert-success d-none" id="successBox"></div>

                <form id="signupForm">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" id="name" class="form-control" placeholder="Enter your name" required />
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" id="email" class="form-control" placeholder="Enter your email" required />
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" id="password" class="form-control" placeholder="Enter password" required />
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Sign Up</button>
                </form>
             <p class="text-center mt-3">I have an account? <a href="<?= site_url('login') ?>">Login</a></p>

            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById("signupForm");
        form.addEventListener("submit", async (e) => {
            e.preventDefault();

            let payload = {
                name: document.getElementById("name").value,
                email: document.getElementById("email").value,
                password: document.getElementById("password").value,
            };

            try {
                const res = await fetch("<?= site_url('signup') ?>", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(payload)
                });

                const data = await res.json();

                if (data.status === 0) {
                    console.log(data);
                    document.getElementById("errorBox").innerText = data.message;
                    document.getElementById("errorBox").classList.remove("d-none");
                } else {
                    document.getElementById("successBox").innerText = data.message;
                    document.getElementById("successBox").classList.remove("d-none");
                    setTimeout(()=>{
                        window.location.href = data.redirect;
                    },1000);
                }
            } catch (err) {
                document.getElementById("errorBox").innerText = "Something went wrong";
                document.getElementById("errorBox").classList.remove("d-none");
            }
        });
    </script>
</body>
</html>
