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
        <div class="section-rail mb-3">
            <h2 class="mb-0">⚙️ Quiz Settings</h2>
            <a class="btn align-content-center btn-outline-secondary" href="/admin/dashboard.php">← Back</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success" style="background: rgba(0, 208, 132, 0.1); border-left: 4px solid #00d084; color: #00d084;">✓ <?= e($message); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger" style="background: rgba(255, 68, 68, 0.1); border-left: 4px solid #ff4444; color: #ff4444;">✗ <?= e($error); ?></div>
        <?php endif; ?>

        <div style="margin-bottom: 2rem; padding: 1.5rem; background: rgba(212, 175, 55, 0.08); border-radius: 15px; border-left: 4px solid var(--primary);">
            <h5 style="margin-top: 0; color: var(--primary);">🎯 Quiz Configuration</h5>
            <p class="text-secondary" style="margin: 0;">Configure how many questions appear in each quiz session. This setting affects all users.</p>
        </div>

        <form method="post">
            <label class="form-label" for="quiz_question_count" style="color: var(--text); font-weight: 600;">📝 Number of questions per quiz session</label>
            <input id="quiz_question_count" name="quiz_question_count" type="number" min="1" max="100" class="form-control mb-3" value="<?= $currentCount; ?>" required style="font-size: 1.2rem; padding: 1rem;">
            
            <div style="padding: 1.2rem; background: rgba(30, 144, 255, 0.08); border-radius: 12px; border-left: 4px solid var(--secondary); margin-bottom: 2rem;">
                <p class="text-secondary" style="margin: 0; font-size: 0.9rem;">
                    <strong style="color: var(--secondary);">Current Setting:</strong> Each quiz will contain exactly <strong style="color: var(--primary);"><?= $currentCount; ?></strong> random questions from your question bank.
                </p>
            </div>

            <div class="d-flex justify-content-between gap-2">
                <a href="/admin/dashboard.php" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-accent">💾 Save Settings</button>
            </div>
        </form>
    </div>
</div>
<?php render_footer(true); ?>
