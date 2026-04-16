<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; }
        .navbar { shadow-sm: 0 2px 4px rgba(0,0,0,.08); }
        .card { border: none; border-radius: 12px; }
        .btn-primary { background-color: #4e73df; border: none; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">🎓 StudentPortal</a>
        <div class="ms-auto d-flex align-items-center">
            <?php if(session()->get('user')): ?>
                <a class="nav-link text-white me-3" href="<?= base_url('profile') ?>">My Profile</a>
                <a class="btn btn-outline-light btn-sm" href="<?= base_url('logout') ?>">Logout</a>
            <?php else: ?>
                <a class="nav-link text-white me-3" href="<?= base_url('login') ?>">Login</a>
                <a class="btn btn-primary btn-sm" href="<?= base_url('register') ?>">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">
    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Student System</a>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('profile') ?>">My Profile</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <?= $this->renderSection('content') ?>
    </div>
</body>