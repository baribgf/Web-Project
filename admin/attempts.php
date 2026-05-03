<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/view.php';

require_admin();

$per_page = 10;
$current_page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($current_page - 1) * $per_page;

// get total count of attempts
$count_result = db()->query('SELECT COUNT(*) as total FROM attempts')->fetch();
$total_attempts = (int) $count_result['total'];
$total_pages = (int) ceil($total_attempts / $per_page);

// ensure current page doesn't exceed total pages
$current_page = min($current_page, max(1, $total_pages));
$offset = ($current_page - 1) * $per_page;

$attempts = db()->query(
    'SELECT id, username, score, total_questions, percentage, started_at, finished_at, created_at 
     FROM attempts ORDER BY id DESC LIMIT ' . $per_page . ' OFFSET ' . $offset
)->fetchAll();

render_header('Attempts', true);
?>
<div class="hero-shell">
    <div class="admin-card p-4 fade-up">
        <div class="section-rail mb-3">
            <h2 class="mb-0">📈 Quiz Attempts</h2>
            <a class="btn align-content-center btn-outline-secondary" href="/admin/dashboard.php">← Back</a>
        </div>

        <div style="margin-bottom: 1.5rem; padding: 1rem; background: rgba(30, 144, 255, 0.08); border-radius: 12px; border-left: 4px solid var(--secondary);">
            <p class="text-secondary" style="margin: 0;">
                <strong style="color: var(--secondary);">Page <?= $current_page; ?> of <?= $total_pages; ?></strong> | 
                Showing quiz performance history and user progress
            </p>
        </div>

        <div class="table-shell">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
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
                            <td style="color: var(--primary); font-weight: 700;"><?= (int) $attempt['id']; ?></td>
                            <td><strong><?= e($attempt['username']); ?></strong></td>
                            <td>
                                <span style="color: <?= ((float) $attempt['percentage'] >= 70) ? '#00d084' : '#ff6b35'; ?>; font-weight: 600;">
                                    <?= (int) $attempt['score']; ?> / <?= (int) $attempt['total_questions']; ?>
                                </span>
                            </td>
                            <td>
                                <span style="color: <?= ((float) $attempt['percentage'] >= 70) ? 'var(--secondary)' : '#ff4444'; ?>; font-weight: 600;">
                                    <?= number_format((float) $attempt['percentage'], 1); ?>%
                                </span>
                            </td>
                            <td><small style="color: var(--text-muted);"><?= e($attempt['started_at']); ?></small></td>
                            <td><small style="color: var(--accent-3);"><?= e($attempt['finished_at']); ?></small></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pages > 1): ?>
            <nav class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted small">
                    Showing <?= ($offset + 1); ?> - <?= min($offset + $per_page, $total_attempts); ?> of
                    <?= $total_attempts; ?> attempts
                </div>
                <ul class="pagination mb-0">
                    <?php if ($current_page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=1">|<</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $current_page - 1; ?>"><</a>
                        </li>
                    <?php else: ?>
                        <li class="page-item disabled">
                            <span class="page-link">|<</span>
                        </li>
                        <li class="page-item disabled">
                            <span class="page-link"><</span>
                        </li>
                    <?php endif; ?>

                    <?php
                    $start = max(1, $current_page - 2);
                    $end = min($total_pages, $current_page + 2);

                    if ($start > 1): ?>
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = $start; $i <= $end; $i++): ?>
                        <li class="page-item <?= $i === $current_page ? 'active' : ''; ?>">
                            <?php if ($i === $current_page): ?>
                                <span class="page-link"><?= $i; ?></span>
                            <?php else: ?>
                                <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                            <?php endif; ?>
                        </li>
                    <?php endfor; ?>

                    <?php if ($end < $total_pages): ?>
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    <?php endif; ?>

                    <?php if ($current_page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $current_page + 1; ?>">></a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $total_pages; ?>">>|</a>
                        </li>
                    <?php else: ?>
                        <li class="page-item disabled">
                            <span class="page-link">></span>
                        </li>
                        <li class="page-item disabled">
                            <span class="page-link">>|</span>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>
<?php render_footer(true); ?>