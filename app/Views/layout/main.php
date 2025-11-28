<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: #0A2342;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 30px;
            color: #fff;
            box-shadow: 4px 0 15px rgba(0,0,0,0.2);
        }

        .sidebar h2 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 1px;
            padding-left: 25px;
        }

        .sidebar-menu {
            margin-top: 30px;
            list-style: none;
            padding-left: 0;
        }

        .sidebar-menu li {
            margin-bottom: 18px; /* More space between items */
        }

        .sidebar-menu a {
            display: block;
            padding: 14px 25px;
            border-radius: 12px;
            font-size: 17px; /* Increased text size */
            font-weight: 500;
            text-decoration: none;
            color: #e2e8f0;
            transition: background-color .25s ease, color .25s ease;
        }

        .sidebar-menu a:hover {
            background-color: #133B6E; /* Only background changes */
            color: #fff;
        }

        .sidebar-menu a.active {
            background-color: #1A4D8F;
            color: #fff;
        }

        .logout-btn:hover {
            background-color: #b91c1c !important;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        /* Theme toggle button */
        #themeToggle {
            display: block;
            width: calc(100% - 50px);
            margin: 0 25px 15px 25px;
            padding: 10px 0;
            border: none;
            border-radius: 12px;
            background-color: #1A4D8F;
            color: #fff;
            font-weight: 500;
            cursor: pointer;
            transition: background .25s;
        }

        #themeToggle:hover {
            background-color: #133B6E;
        }

        /* Dark theme body */
        body.dark {
            background-color: #1e293b;
            color: #f8fafc;
        }

        body.dark .main-content {
            background-color: #1e293b;
            color: #f8fafc;
        }
    </style>
</head>

<body class="bg-light">

<!-- SIDEBAR -->
<div class="sidebar">

    <h2>Dashboard</h2>

    <ul class="sidebar-menu">

        <li>
            <a href="<?= site_url('dashboard') ?>">Dashboard</a>
        </li>

        <li>
            <a href="<?= site_url('dashboard/update-profile') ?>">Update Profile</a>
        </li>

        <li>
            <a href="<?= site_url('dashboard/activity-logs') ?>">Activity Logs</a>
        </li>

        <li>
            <a href="<?= site_url('dashboard/analytical') ?>">Analytical Page</a>
        </li>

        <li>
            <a href="<?= site_url('dashboard/logout') ?>" class="logout-btn">Logout</a>
        </li>

    </ul>

    <!-- THEME TOGGLE BUTTON -->
    <button id="themeToggle">Dark Mode</button>

    <!-- PROFILE BLOCK (column layout) -->
    <li class="text-center" style="margin-top: 10px;">

        <?php if (session()->has('img_url')): ?>
            <img src="<?= esc(session()->get('img_url')) ?>" 
                 alt="Profile Image"
                 class="img-thumbnail rounded-circle shadow"
                 style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #fff; margin-left: -10px;">
        <?php endif; ?>

        <?php if (session()->has('name')): ?>
            <p class="fw-bold text-white mt-2" 
               style="font-size: 16px; margin-left: -10px;">
               <?= esc(session()->get('name')) ?>
            </p>
        <?php endif; ?>

    </li>

</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <?= $this->renderSection('content') ?>
</div>

<script>
// Theme toggle logic
const themeToggle = document.getElementById('themeToggle');

// Load saved theme
const savedTheme = localStorage.getItem('theme');
if(savedTheme === 'dark') {
    document.body.classList.add('dark');
    themeToggle.textContent = 'Light Mode';
}

themeToggle.addEventListener('click', () => {
    document.body.classList.toggle('dark');

    if(document.body.classList.contains('dark')) {
        localStorage.setItem('theme', 'dark');
        themeToggle.textContent = 'Light Mode';
    } else {
        localStorage.setItem('theme', 'light');
        themeToggle.textContent = 'Dark Mode';
    }
});
</script>

</body>
</html>
