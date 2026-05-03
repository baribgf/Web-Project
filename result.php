<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/view.php';

$result = $_SESSION['quiz_result'] ?? null;
if (!$result) {
    redirect('/index.php');
}

$questionMap = [];
foreach ($result['questions'] as $question) {
    $questionMap[(int) $question['id']] = $question;
}

render_header('Results');
?>
<div class="hero-shell">
    <div class="result-card p-4 fade-up">
        <div class="section-rail">
            <div>
                <h2 style="margin-bottom: 0.25rem;">Results!</h2>
                <p class="text-secondary" style="margin: 0;">Player: <span style="color: var(--primary); font-weight: 600;"><?= e($result['username']); ?></span></p>
            </div>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="/index.php" class="btn btn-outline-dark btn-sm">New Quiz</a>
                <form method="post" action="/exit.php" style="margin: 0;">
                    <button type="submit" class="btn btn-outline-danger btn-sm">Exit</button>
                </form>
            </div>
        </div>

        <div class="stat-grid">
            <div class="stat-card">
                <div class="text-secondary" style="font-size: 0.85rem; text-transform: uppercase;">📈 Score</div>
                <h3 style="margin: 0.75rem 0; color: var(--primary);"><?= (int) $result['score']; ?>/<?= (int) $result['total']; ?></h3>
            </div>
            <div class="stat-card">
                <div class="text-secondary" style="font-size: 0.85rem; text-transform: uppercase;">📊 Percentage</div>
                <h3 style="margin: 0.75rem 0; color: var(--secondary);"><?= e((string) $result['percentage']); ?>%</h3>
            </div>
            <div class="stat-card">
                <div class="text-secondary" style="font-size: 0.85rem; text-transform: uppercase;">🏆 Status</div>
                <h3 style="margin: 0.75rem 0; color: <?= ((float) $result['percentage'] >= 70) ? 'var(--success)' : 'var(--danger)'; ?>;">
                    <?= ((float) $result['percentage'] >= 70) ? '✓ Pass' : '↻ Retry'; ?>
                </h3>
            </div>
        </div>

        <?php foreach ($result['details'] as $idx => $detail): ?>
            <?php $question = $questionMap[(int) $detail['question_id']] ?? null; ?>
            <?php if (!$question) continue; ?>
            <div class="question-block <?= $detail['is_correct'] ? 'result-ok' : 'result-bad'; ?> fade-up">
                <h5 style="margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <?= $detail['is_correct'] ? '✓' : '✗'; ?> Q<?= $idx + 1; ?>: <?= e($question['text']); ?>
                </h5>
                <div class="text-secondary" style="font-size: 0.85rem; margin-bottom: 1rem;">Type: <?= e($question['type']); ?></div>
                <?php
                $selectedSet = array_flip(array_map('intval', $detail['selected']));
                $correctSet = array_flip(array_map('intval', $detail['correct']));
                ?>
                <ul style="margin: 0;">
                    <?php foreach ($question['answers'] as $answer): ?>
                        <?php
                        $aid = (int) $answer['id'];
                        $isSelected = isset($selectedSet[$aid]);
                        $isCorrect = isset($correctSet[$aid]);
                        ?>
                        <li style="color: <?= $isSelected ? 'var(--text)' : 'var(--text-muted)'; ?>;">
                            <span><?= e($answer['text']); ?></span>
                            <?php if ($isCorrect): ?>
                                <strong style="color: var(--success); margin-left: auto;">✓</strong>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php
unset($_SESSION['quiz_result']);
render_footer();
