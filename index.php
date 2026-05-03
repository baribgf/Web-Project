<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/view.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = normalize_username($_POST['username'] ?? '');

    if ($username === '' || mb_strlen($username) < 3) {
        $error = 'Username must be at least 3 characters.';
    } else {
        $_SESSION[quiz_session_key()] = [
            'username' => $username,
        ];
        $questionCount = get_quiz_question_count();
        if ($questionCount > 0) {
            redirect('/quiz.php');
        } else {
            $error = 'No questions available. Contact administrator.';
        }
    }
}

render_header('Start Quiz');
?>
<div class="hero-shell">
    <div class="hero-card fade-up">
        <div style="margin-bottom: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div class="brand-mark"><?= app_name(); ?></div>
                <a class="btn btn-outline-dark btn-sm" href="/admin/login.php">Admin</a>
            </div>
        </div>

        <h1 style="margin-bottom: 0.5rem;">Quick Quiz</h1>
        <p class="text-secondary" style="margin-bottom: 1.5rem;">Test your knowledge with randomized questions</p>

        <div class="page-chips">
            <div class="page-chip"><strong>Random</strong> Questions</div>
            <div class="page-chip"><strong>Instant</strong> Results</div>
            <div class="page-chip"><strong>Admin</strong> Panel</div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger mt-4" style="margin-bottom: 1.5rem;"><?= e($error); ?></div>
        <?php endif; ?>

        <form method="post" style="margin-top: 2rem;">
            <label class="form-label" for="username">Your Username</label>
            <input id="username" name="username" class="form-control" maxlength="100" required placeholder="Enter username">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem;">
                <small class="text-secondary">Randomized quiz with instant grading</small>
                <button type="submit" class="btn btn-accent">Start →</button>
            </div>
        </form>
    </div>
</div>
<?php render_footer(); ?>