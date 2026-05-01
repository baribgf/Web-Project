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
        <div class="section-rail mb-3">
            <div>
                <h2 class="mb-1">Results Summary</h2>
                <p class="text-secondary mb-0">Participant: <strong><?= e($result['username']); ?></strong></p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="/quiz.php" class="btn btn-outline-dark btn-sm">Try Another Quiz</a>
                <form method="post" action="/exit.php" class="m-0">
                    <button type="submit" class="btn btn-outline-danger btn-sm">Exit Quiz</button>
                </form>
            </div>
        </div>

        <div class="stat-grid mb-4">
            <div class="stat-card">
                <div class="text-secondary">Score</div>
                <h3 class="mb-0"><?= (int) $result['score']; ?> / <?= (int) $result['total']; ?></h3>
            </div>
            <div class="stat-card">
                <div class="text-secondary">Percentage</div>
                <h3 class="mb-0"><?= e((string) $result['percentage']); ?>%</h3>
            </div>
            <div class="stat-card">
                <div class="text-secondary">Performance</div>
                <h3 class="mb-0"><?= ((float) $result['percentage'] >= 70) ? 'Strong' : 'Keep going'; ?></h3>
            </div>
        </div>

        <?php foreach ($result['details'] as $idx => $detail): ?>
            <?php $question = $questionMap[(int) $detail['question_id']] ?? null; ?>
            <?php if (!$question) {
                continue;
            } ?>
            <div class="question-block <?= $detail['is_correct'] ? 'result-ok' : 'result-bad'; ?> fade-up">
                <h5>Q<?= $idx + 1; ?>. <?= e($question['text']); ?></h5>
                <div class="small text-secondary mb-2">Type: <?= e($question['type']); ?></div>
                <?php
                $selectedSet = array_flip(array_map('intval', $detail['selected']));
                $correctSet = array_flip(array_map('intval', $detail['correct']));
                ?>
                <ul class="mb-1">
                    <?php foreach ($question['answers'] as $answer): ?>
                        <?php
                        $aid = (int) $answer['id'];
                        $isSelected = isset($selectedSet[$aid]);
                        $isCorrect = isset($correctSet[$aid]);
                        ?>
                        <li class="text-<?= $isSelected ? 'dark' : 'secondary'; ?> d-flex align-items-center gap-2">
                            <span><?= e($answer['text']); ?></span>
                            <?php if ($isCorrect): ?>
                                <strong class="text-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-check-lg" viewBox="0 0 16 16" style="vertical-align: center;">
                                        <path
                                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425z" />
                                    </svg>
                                </strong>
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
