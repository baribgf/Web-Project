<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/view.php';

require_admin();

$totalQuestions = (int) db()->query('SELECT COUNT(*) FROM questions')->fetchColumn();
$totalAttempts = (int) db()->query('SELECT COUNT(*) FROM attempts')->fetchColumn();
$averageScore = (float) db()->query('SELECT COALESCE(AVG(percentage), 0) FROM attempts')->fetchColumn();
$totalScore = (int) db()->query('SELECT COALESCE(SUM(score), 0) FROM attempts')->fetchColumn();
$questionCountSetting = get_quiz_question_count();

render_header('Dashboard', true);
?>
<div class="hero-shell">
    <div class="admin-card p-4 fade-up">
        <div class="section-rail mb-3">
            <div>
                <h2 class="mb-1">⚡ Admin Dashboard</h2>
                <p class="text-secondary mb-0">Manage your quiz empire with advanced controls</p>
            </div>
            <a class="btn btn-outline-danger" href="/admin/logout.php">⏻ Logout</a>
        </div>

        <div class="stat-grid mb-4">
            <div class="stat-card">
                <div class="text-secondary">📚 Questions</div>
                <h3 class="mb-0"><?= $totalQuestions; ?></h3>
            </div>
            <div class="stat-card">
                <div class="text-secondary">📝 Attempts</div>
                <h3 class="mb-0"><?= $totalAttempts; ?></h3>
            </div>
            <div class="stat-card">
                <div class="text-secondary">📊 Avg Score</div>
                <h3 class="mb-0"><?= number_format($averageScore, 1); ?>%</h3>
            </div>
            <div class="stat-card">
                <div class="text-secondary">🎯 Quiz Size</div>
                <h3 class="mb-0"><?= $questionCountSetting; ?></h3>
            </div>
            <div class="stat-card">
                <div class="text-secondary">🏆 Total Points</div>
                <h3 class="mb-0"><?= $totalScore; ?></h3>
            </div>
            <div class="stat-card">
                <div class="text-secondary">✨ Success Rate</div>
                <h3 class="mb-0"><?= $totalAttempts > 0 ? number_format((($totalScore / ($totalAttempts * $questionCountSetting)) * 100), 1) : 0; ?>%</h3>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
            <a class="btn btn-accent" href="/admin/questions.php" style="padding: 1.2rem; text-align: center;">📖 Manage Questions</a>
            <a class="btn btn-outline-dark" href="/admin/settings.php" style="padding: 1.2rem; text-align: center;">⚙️ Quiz Settings</a>
            <a class="btn btn-outline-dark" href="/admin/attempts.php" style="padding: 1.2rem; text-align: center;">📈 View Attempts</a>
        </div>

        <div style="padding: 1.5rem; background: rgba(212, 175, 55, 0.08); border-radius: 15px; border-left: 4px solid var(--primary);">
            <h5 style="margin-top: 0; color: var(--primary);">💡 Quick Stats</h5>
            <p class="text-secondary" style="margin: 0;">Questions per session: <strong style="color: var(--primary);"><?= $questionCountSetting; ?></strong> | Total attempts recorded: <strong style="color: var(--primary);"><?= $totalAttempts; ?></strong></p>
        </div>
    </div>
</div>
<?php render_footer(true); ?>
