<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/view.php';

$qsk = quiz_session_key();
if (!$_SESSION[$qsk]) {
    redirect('/index.php');
}

if (!isset($_SESSION[$qsk]['username'])) {
    redirect('/index.php');
}

$questionCount = get_quiz_question_count();
if ($questionCount < 1) {
    redirect('/index.php');
}

$questionIds = fetch_random_question_ids($questionCount);
$_SESSION[$qsk]['question_ids'] = $questionIds;
$_SESSION[$qsk]['started_at'] = date('Y-m-d H:i:s');
$quiz = $_SESSION[$qsk];
$questions = fetch_questions_with_answers(array_map('intval', $quiz['question_ids']));
if ($questions === []) {
    unset($_SESSION[$qsk]);
    redirect('/index.php');
}

render_header('Quiz');
?>
<div class="hero-shell">
    <div class="quiz-card p-4 fade-up">
        <div class="section-rail mb-3">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h2 class="mb-1">Quiz Session</h2>
                    <span class="badge-soft"><?= count($questions); ?> Questions</span>
                </div>
                <p class="text-secondary mb-0">Participant: <strong><?= e($quiz['username']); ?></strong></p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge-soft" data-tone="muted">Answer all questions before submitting</span>
                <form method="post" action="/exit.php" class="m-0">
                    <button type="submit" class="btn btn-outline-danger btn-sm">Exit Quiz</button>
                </form>
            </div>
        </div>

        <form method="post" action="/submit.php">
            <?php foreach ($questions as $index => $question): ?>
                <div class="question-block fade-up">
                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <h5 class="mb-1">Q<?= $index + 1; ?>. <?= e($question['text']); ?></h5>
                        <span class="badge-soft"><?= e($question['type']); ?></span>
                    </div>
                    <?php if (!empty($question['category'])): ?>
                        <small class="text-secondary d-block mb-2">Category: <?= e($question['category']); ?></small>
                    <?php endif; ?>

                    <div>
                        <?php foreach ($question['answers'] as $answer): ?>
                            <label class="option-line d-flex align-items-center gap-2">
                                <?php if ($question['type'] === 'SCQ'): ?>
                                    <input type="radio" name="answers[<?= (int) $question['id']; ?>][]"
                                        value="<?= (int) $answer['id']; ?>">
                                <?php else: ?>
                                    <input type="checkbox" name="answers[<?= (int) $question['id']; ?>][]"
                                        value="<?= (int) $answer['id']; ?>">
                                <?php endif; ?>
                                <span><?= e($answer['text']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-accent">Submit Quiz</button>
            </div>
        </form>
    </div>
</div>
<?php render_footer(); ?>