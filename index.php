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
        <div style="margin-bottom: 2.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div class="brand-mark"><?= app_name(); ?></div>
                <a class="btn btn-outline-dark btn-sm" href="/admin/login.php">Admin Portal</a>
            </div>
        </div>

        <div style="margin-bottom: 2rem;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h1 style="margin-bottom: 1rem;">Ready to Test?</h1>
                <p class="text-secondary" style="font-size: 1.05rem;">Challenge yourself with smart quizzes and instant feedback</p>
            </div>

            <div class="page-chips" style="justify-content: center;">
                <div class="page-chip">⚡ <strong>Instant</strong> Results</div>
                <div class="page-chip">🎲 <strong>Random</strong> Questions</div>
                <div class="page-chip">🏆 <strong>Track</strong> Progress</div>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger" style="margin-bottom: 1.5rem;"><?= e($error); ?></div>
        <?php endif; ?>

        <form method="post">
            <label class="form-label" for="username">Enter Your Name</label>
            <input id="username" name="username" class="form-control" maxlength="100" required placeholder="Your awesome username...">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; flex-wrap: wrap; gap: 1rem;">
                <small class="text-secondary">Begin your quiz journey</small>
                <button type="submit" class="btn btn-accent">Start Quiz →</button>
            </div>
        </form>
    </div>
</div>
<?php render_footer(); ?>