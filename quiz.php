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
        <div class="section-rail">
            <div>
                <h2 style="margin-bottom: 0.25rem;">🚀 Quiz Time!</h2>
                <p class="text-secondary" style="margin: 0;">Player: <span style="color: var(--primary); font-weight: 600;"><?= e($quiz['username']); ?></span></p>
            </div>
            <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                <span class="badge-soft">📊 <?= count($questions); ?> Questions</span>
                <form method="post" action="/exit.php" style="margin: 0;">
                    <button type="submit" class="btn btn-outline-danger btn-sm">Exit Quiz</button>
                </form>
            </div>
        </div>

        <form method="post" action="/submit.php">
            <?php foreach ($questions as $index => $question): ?>
                <div class="question-block fade-up">
                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 1rem; margin-bottom: 0.75rem;">
                        <h5 style="margin: 0; flex: 1;">Q<?= $index + 1; ?> • <?= e($question['text']); ?></h5>
                        <span class="badge-soft"><?= e($question['type']); ?></span>
                    </div>
                    <?php if (!empty($question['category'])): ?>
                        <small class="text-secondary" style="display: block; margin-bottom: 1rem;">📁 <?= e($question['category']); ?></small>
                    <?php endif; ?>

                    <div>
                        <?php foreach ($question['answers'] as $answer): ?>
                            <label class="option-line">
                                <?php if ($question['type'] === 'SCQ'): ?>
                                    <input type="radio" name="answers[<?= (int) $question['id']; ?>][]" value="<?= (int) $answer['id']; ?>">
                                <?php else: ?>
                                    <input type="checkbox" name="answers[<?= (int) $question['id']; ?>][]" value="<?= (int) $answer['id']; ?>">
                                <?php endif; ?>
                                <span><?= e($answer['text']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-accent">Submit Quiz ✓</button>
            </div>
        </form>
    </div>
</div>
<?php render_footer(); ?>