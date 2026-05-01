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
<div class="hero-shell" style="width: 65%;">
    <div class="hero-card fade-up">
        <div class="section-rail mb-4">
            <div class="brand-mark"><?= app_name(); ?></div>
            <a class="btn btn-outline-dark" href="/admin/login.php">Admin Login</a>
        </div>

        <div class="row g-4 align-items-end">
            <div class="col-lg-7">
                <div class="page-lede">
                    <div class="kicker mb-2">Quick start</div>
                    <h1 class="mb-3">Practice fast. Score fair.</h1>
                    <p class="text-secondary mb-0">Start a temporary quiz session with randomized SCQ and MCQ
                        questions, then review your score instantly when you finish.</p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="page-chips justify-content-lg-center">
                    <div class="page-chip"><strong>Random</strong> question order</div>
                    <div class="page-chip"><strong>Instant</strong> grading</div>
                    <div class="page-chip"><strong>Admin</strong> controls</div>
                </div>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger mt-4 mb-0"><?= e($error); ?></div>
        <?php endif; ?>

        <form class="mt-4" method="post" novalidate>
            <label class="form-label" for="username">Choose a Username</label>
            <input id="username" name="username" class="form-control" maxlength="100" required
                placeholder="e.g. imane">
            <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                <small class="field-hint">Quiz length is configured by the administrator.</small>
                <button type="submit" class="btn btn-accent">Start Quiz</button>
            </div>
        </form>
    </div>
</div>
<?php render_footer(); ?>