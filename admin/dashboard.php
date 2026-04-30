<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/view.php';

require_admin();

$totalQuestions = (int) db()->query('SELECT COUNT(*) FROM questions')->fetchColumn();
$totalAttempts = (int) db()->query('SELECT COUNT(*) FROM attempts')->fetchColumn();
$averageScore = (float) db()->query('SELECT COALESCE(AVG(percentage), 0) FROM attempts')->fetchColumn();
$questionCountSetting = get_quiz_question_count();

render_header('Dashboard', true);
?>
<div class="hero-shell">
    <div class="admin-card p-4 fade-up">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 class="mb-1">Admin Dashboard</h2>
                <p class="text-secondary mb-0">Control your quiz bank and monitor performance.</p>
            </div>
            <a class="btn btn-outline-danger" href="/admin/logout.php">Logout</a>
        </div>

        <div class="stat-grid mb-4">
            <div class="stat-card">
                <div class="text-secondary">Questions</div>
                <h3 class="mb-0"><?= $totalQuestions; ?></h3>
            </div>
            <div class="stat-card">
                <div class="text-secondary">Attempts</div>
                <h3 class="mb-0"><?= $totalAttempts; ?></h3>
            </div>
            <div class="stat-card">
                <div class="text-secondary">Avg Percentage</div>
                <h3 class="mb-0"><?= number_format($averageScore, 2); ?>%</h3>
            </div>
            <div class="stat-card">
                <div class="text-secondary">Quiz Size</div>
                <h3 class="mb-0"><?= $questionCountSetting; ?> Q</h3>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-accent" href="/admin/questions.php">Manage Questions</a>
            <a class="btn align-content-center btn-outline-dark" href="/admin/settings.php">Quiz Settings</a>
            <a class="btn align-content-center btn-outline-dark" href="/admin/attempts.php">View Attempts</a>
        </div>
    </div>
</div>
<?php render_footer(true); ?>
