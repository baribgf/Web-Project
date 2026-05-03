<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/view.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int) $_POST['delete_id'];
    $stmt = db()->prepare('DELETE FROM questions WHERE id = :id');
    $stmt->execute(['id' => $deleteId]);
    redirect('/admin/questions.php');
}

$sql = 'SELECT q.id, q.question_text, q.type, c.name AS category_name, COUNT(a.id) AS answer_count
        FROM questions q
        LEFT JOIN categories c ON c.id = q.category_id
        LEFT JOIN answers a ON a.question_id = q.id
        GROUP BY q.id, q.question_text, q.type, c.name
        ORDER BY q.id ASC';
$questions = db()->query($sql)->fetchAll();

render_header('Questions', true);
?>
<div class="hero-shell">
    <div class="admin-card p-4 fade-up">
        <div class="section-rail mb-3">
            <h2 class="mb-0">📖 Question Bank</h2>
            <div class="d-flex gap-2">
                <a class="btn align-content-center btn-outline-secondary" href="/admin/dashboard.php">← Back</a>
                <a class="btn btn-accent" href="/admin/question_form.php">➕ New Question</a>
            </div>
        </div>

        <div style="margin-bottom: 1.5rem; padding: 1rem; background: rgba(212, 175, 55, 0.08); border-radius: 12px; border-left: 4px solid var(--primary);">
            <p class="text-secondary" style="margin: 0;">
                <strong style="color: var(--primary);"><?= count($questions); ?></strong> questions in total | 
                <strong style="color: var(--secondary);">Create, Edit, and Delete</strong> questions easily
            </p>
        </div>

        <div class="table-shell">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Question</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Answers</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $question): ?>
                        <tr>
                            <td style="color: var(--primary); font-weight: 700;"><?= (int) $question['id']; ?></td>
                            <td><?= e(mb_strimwidth($question['question_text'], 0, 95, '...')); ?></td>
                            <td><span class="badge-soft"><?= e($question['type']); ?></span></td>
                            <td><small style="color: var(--accent-3);"><?= e($question['category_name'] ?: '—'); ?></small></td>
                            <td style="color: var(--secondary); font-weight: 600;"><?= (int) $question['answer_count']; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <a class="btn btn-sm" href="/admin/question_form.php?id=<?= (int) $question['id']; ?>" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16"><path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/><path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/></svg>
                                    </a>
                                    <form method="post" class="d-inline" onsubmit="return confirm('Delete this question? This cannot be undone.');">
                                        <input type="hidden" name="delete_id" value="<?= (int) $question['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16"><path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php render_footer(true); ?>