<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/index.php');
}

$quiz = $_SESSION[quiz_session_key()] ?? null;
if (!$quiz || empty($quiz['question_ids'])) {
    redirect('/index.php');
}

$questions = fetch_questions_with_answers(array_map('intval', $quiz['question_ids']));
if ($questions === []) {
    unset($_SESSION[quiz_session_key()]);
    redirect('/index.php');
}

$submitted = $_POST['answers'] ?? [];
$result = grade_attempt($questions, $submitted);
$total = count($questions);
$score = $result['score'];
$percentage = $total > 0 ? round(($score / $total) * 100, 2) : 0;

$pdo = db();
$pdo->beginTransaction();

try {
    $attemptStmt = $pdo->prepare(
        'INSERT INTO attempts (username, score, total_questions, percentage, started_at, finished_at)
         VALUES (:username, :score, :total, :percentage, :started_at, :finished_at)'
    );
    $attemptStmt->execute([
        'username' => $quiz['username'],
        'score' => $score,
        'total' => $total,
        'percentage' => $percentage,
        'started_at' => $quiz['started_at'],
        'finished_at' => date('Y-m-d H:i:s'),
    ]);

    $attemptId = (int) $pdo->lastInsertId();

    $detailStmt = $pdo->prepare(
        'INSERT INTO attempt_answers (attempt_id, question_id, selected_answer_ids, is_correct)
         VALUES (:attempt_id, :question_id, :selected_answer_ids, :is_correct)'
    );

    foreach ($result['details'] as $detail) {
        $detailStmt->execute([
            'attempt_id' => $attemptId,
            'question_id' => $detail['question_id'],
            'selected_answer_ids' => json_encode($detail['selected'], JSON_THROW_ON_ERROR),
            'is_correct' => $detail['is_correct'] ? 1 : 0,
        ]);
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $e;
}

$_SESSION['quiz_result'] = [
    'username' => $quiz['username'],
    'score' => $score,
    'total' => $total,
    'percentage' => $percentage,
    'details' => $result['details'],
    'questions' => $questions,
];

// unset($_SESSION[quiz_session_key()]);
redirect('/result.php');
