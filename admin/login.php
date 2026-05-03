<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/view.php';

if (admin_id() !== null) {
    redirect('/admin/dashboard.php');
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } elseif (!login_admin($username, $password)) {
        $error = 'Invalid credentials.';
    } else {
        redirect('/admin/dashboard.php');
    }
}

render_header('Admin Login', true);
?>
<div class="hero-shell">
    <div class="admin-card p-4 fade-up" style="max-width: 520px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2 class="mb-2">🔐 Admin Portal</h2>
            <p class="text-secondary">Secure access to quiz management</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error); ?></div>
        <?php endif; ?>

        <form method="post">
            <label class="form-label" for="username">👤 Username</label>
            <input id="username" name="username" class="form-control mb-3" autocomplete="username" required placeholder="Enter your admin username">

            <label class="form-label" for="password">🔑 Password</label>
            <input id="password" type="password" name="password" class="form-control mb-3" autocomplete="current-password" required placeholder="Enter your password">

            <div class="d-flex justify-content-between gap-2">
                <a href="/" class="btn align-content-center btn-outline-dark">← Home</a>
                <button type="submit" class="btn btn-accent">Sign In →</button>
            </div>
        </form>
    </div>
</div>
<?php render_footer(true); ?>
