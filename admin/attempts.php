<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/view.php';

require_admin();

$attempts = db()->query('SELECT id, username, score, total_questions, percentage, started_at, finished_at, created_at FROM attempts ORDER BY id DESC')->fetchAll();

render_header('Attempts', true);
?>
<div class="hero-shell">
    <div class="admin-card p-4 fade-up">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">User Attempts</h2>
            <a class="btn btn-outline-secondary" href="/admin/dashboard.php">Back</a>
        </div>

        <div class="table-shell">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Started</th>
                        <th>Finished</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attempts as $attempt): ?>
                        <tr>
                            <td><?= (int) $attempt['id']; ?></td>
                            <td><?= e($attempt['username']); ?></td>
                            <td><?= (int) $attempt['score']; ?> / <?= (int) $attempt['total_questions']; ?></td>
                            <td><?= number_format((float) $attempt['percentage'], 2); ?>%</td>
                            <td><?= e($attempt['started_at']); ?></td>
                            <td><?= e($attempt['finished_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php render_footer(true); ?>
