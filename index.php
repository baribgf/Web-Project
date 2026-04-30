<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/view.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = normalize_username($_POST['username'] ?? '');

    if ($username === '' || mb_strlen($username) < 3) {
        $error = 'Please enter a username with at least 3 characters.';
    } else {
        $_SESSION[quiz_session_key()] = [
            'username' => $username,
        ];
        $questionCount = get_quiz_question_count();
        if ($questionCount > 0) {
            redirect('/quiz.php');
        } else {
            $error = 'No questions are available yet. Please contact the administrator.';
        }
    }
}

render_header('Start Quiz');
?>
<div class="hero-shell">
    <div class="hero-card fade-up">
        <div class="d-flex justify-content-between align-items-start flex-wrap">
            <div>
                <div class="d-flex justify-content-between align-items-center gap-3">
                    <div class="brand-mark"><?= app_name(); ?></div>
                    <a class="btn btn-outline-dark" href="/admin/login.php">Admin Login</a>
                </div>
                <h1 class="my-3">Practice Fast. Score Fair.</h1>
                <p class="text-secondary mb-0">Start a temporary quiz session with randomized SCQ/MCQ questions and
                    instant grading.</p>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger mt-4 mb-0"><?= e($error); ?></div>
        <?php endif; ?>

        <form class="mt-4" method="post" novalidate>
            <label class="form-label" for="username">Choose a Username</label>
            <input id="username" name="username" class="form-control w-75" maxlength="100" required
                placeholder="e.g. bari">
            <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                <small class="text-secondary">Quiz length is configured by the administrator.</small>
                <button type="submit" class="btn btn-accent">Start Quiz</button>
            </div>
        </form>
    </div>
</div>
<?php render_footer(); ?>