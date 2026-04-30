<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/view.php';

require_admin();

$message = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $count = (int) ($_POST['quiz_question_count'] ?? 0);
    if ($count < 1 || $count > 100) {
        $error = 'Quiz question count must be between 1 and 100.';
    } else {
        set_setting('quiz_question_count', (string) $count);
        $message = 'Settings updated successfully.';
    }
}

$currentCount = get_quiz_question_count();

render_header('Settings', true);
?>
<div class="hero-shell">
    <div class="admin-card p-4 fade-up" style="max-width: 700px; margin: 0 auto;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Quiz Settings</h2>
            <a class="btn btn-outline-secondary" href="/admin/dashboard.php">Back</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= e($message); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error); ?></div>
        <?php endif; ?>

        <form method="post">
            <label class="form-label" for="quiz_question_count">Number of questions per quiz session</label>
            <input id="quiz_question_count" name="quiz_question_count" type="number" min="1" max="100" class="form-control mb-3" value="<?= $currentCount; ?>" required>
            <div class="text-end">
                <button type="submit" class="btn btn-accent">Save Settings</button>
            </div>
        </form>
    </div>
</div>
<?php render_footer(true); ?>
