<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/view.php';

require_admin();

$pdo = db();
$questionId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$editing = $questionId !== null;
$error = null;

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

$question = [
    'question_text' => '',
    'type' => 'SCQ',
    'category_id' => '',
    'answers' => [
        ['text' => '', 'is_correct' => false],
        ['text' => '', 'is_correct' => false],
    ],
];

if ($editing) {
    $stmt = $pdo->prepare('SELECT id, question_text, type, category_id FROM questions WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $questionId]);
    $row = $stmt->fetch();

    if (!$row) {
        redirect('/admin/questions.php');
    }

    $answerStmt = $pdo->prepare('SELECT id, answer_text, is_correct FROM answers WHERE question_id = :id ORDER BY id');
    $answerStmt->execute(['id' => $questionId]);
    $answers = $answerStmt->fetchAll();

    $question = [
        'question_text' => $row['question_text'],
        'type' => $row['type'],
        'category_id' => $row['category_id'] ?? '',
        'answers' => array_map(static fn($a) => [
            'id' => (int) $a['id'],
            'text' => $a['answer_text'],
            'is_correct' => (bool) $a['is_correct'],
        ], $answers),
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = trim($_POST['question_text'] ?? '');
    $type = $_POST['type'] ?? 'SCQ';
    $categoryId = $_POST['category_id'] ?? '';
    $answers = $_POST['answers'] ?? [];

    $validTypes = ['SCQ', 'MCQ'];
    if (!in_array($type, $validTypes, true)) {
        $type = 'SCQ';
    }

    $answerRows = [];
    foreach ($answers as $idx => $answerText) {
        $answerText = trim((string) $answerText);
        if ($answerText === '') {
            continue;
        }

        $answerRows[] = [
            'source_index' => (int) $idx,
            'text' => $answerText,
            'is_correct' => false,
        ];
    }

    if ($type === 'SCQ') {
        $correctSingle = isset($_POST['correct_single']) ? (int) $_POST['correct_single'] : -1;
        foreach ($answerRows as &$answerRow) {
            if ($answerRow['source_index'] === $correctSingle) {
                $answerRow['is_correct'] = true;
                break;
            }
        }
        unset($answerRow);
    } else {
        $correctMulti = $_POST['correct_multi'] ?? [];
        $correctSet = array_flip(array_map('intval', $correctMulti));
        foreach ($answerRows as &$answerRow) {
            if (isset($correctSet[$answerRow['source_index']])) {
                $answerRow['is_correct'] = true;
            }
        }
        unset($answerRow);
    }

    $correctCount = 0;
    foreach ($answerRows as $row) {
        if ($row['is_correct']) {
            $correctCount++;
        }
    }

    if ($text === '') {
        $error = 'Question text is required.';
    } elseif (count($answerRows) < 2) {
        $error = 'Please provide at least two answer options.';
    } elseif ($correctCount < 1) {
        $error = 'Please mark at least one correct answer.';
    } elseif ($type === 'SCQ' && $correctCount !== 1) {
        $error = 'SCQ questions must have exactly one correct answer.';
    }

    if ($error === null) {
        $categoryValue = $categoryId !== '' ? (int) $categoryId : null;

        $pdo->beginTransaction();
        try {
            if ($editing) {
                $qStmt = $pdo->prepare(
                    'UPDATE questions SET question_text = :text, type = :type, category_id = :category_id WHERE id = :id'
                );
                $qStmt->execute([
                    'text' => $text,
                    'type' => $type,
                    'category_id' => $categoryValue,
                    'id' => $questionId,
                ]);

                $delStmt = $pdo->prepare('DELETE FROM answers WHERE question_id = :id');
                $delStmt->execute(['id' => $questionId]);
            } else {
                $qStmt = $pdo->prepare(
                    'INSERT INTO questions (question_text, type, category_id) VALUES (:text, :type, :category_id)'
                );
                $qStmt->execute([
                    'text' => $text,
                    'type' => $type,
                    'category_id' => $categoryValue,
                ]);
                $questionId = (int) $pdo->lastInsertId();
            }

            $aStmt = $pdo->prepare(
                'INSERT INTO answers (question_id, answer_text, is_correct) VALUES (:question_id, :answer_text, :is_correct)'
            );

            foreach ($answerRows as $row) {
                $aStmt->execute([
                    'question_id' => $questionId,
                    'answer_text' => $row['text'],
                    'is_correct' => $row['is_correct'] ? 1 : 0,
                ]);
            }

            $pdo->commit();
            redirect('/admin/questions.php');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    $question = [
        'question_text' => $text,
        'type' => $type,
        'category_id' => $categoryId,
        'answers' => array_map(static fn($r) => ['text' => $r['text'], 'is_correct' => $r['is_correct']], $answerRows),
    ];

    if (count($question['answers']) < 2) {
        $question['answers'][] = ['text' => '', 'is_correct' => false];
        $question['answers'][] = ['text' => '', 'is_correct' => false];
    }
}

render_header($editing ? 'Edit Question' : 'Add Question', true);
?>
<div class="hero-shell">
    <div class="admin-card p-4 fade-up">
        <div class="section-rail mb-3">
            <h2 class="mb-0"><?= $editing ? 'Edit Question' : 'Add Question'; ?></h2>
            <a class="btn btn-outline-secondary" href="/admin/questions.php">Back</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error); ?></div>
        <?php endif; ?>

        <form method="post">
            <label class="form-label">Question Text</label>
            <textarea name="question_text" class="form-control mb-3" rows="3"
                required placeholder="Enter some question here.."><?= e($question['question_text']); ?></textarea>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label" for="question-type">Type</label>
                    <select id="question-type" name="type" class="form-select">
                        <option value="SCQ" <?= $question['type'] === 'SCQ' ? 'selected' : ''; ?>>SCQ (Single Choice)
                        </option>
                        <option value="MCQ" <?= $question['type'] === 'MCQ' ? 'selected' : ''; ?>>MCQ (Multiple Choice)
                        </option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="category-id">Category</label>
                    <select id="category-id" name="category_id" class="form-select">
                        <option value="">No Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id']; ?>" <?= (string) $question['category_id'] === (string) $category['id'] ? 'selected' : ''; ?>>
                                <?= e($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="section-rail mb-2">
                <label class="form-label mb-0">Answer Options</label>
                <span class="field-hint">Mark one answer for SCQ or multiple for MCQ.</span>
            </div>
            <div id="answers-wrap" class="mb-2">
            </div>

            <button type="button" id="add-answer-btn" class="btn btn-outline-dark btn-sm mt-2 mb-3">Add Answer</button>

            <div class="text-end">
                <button type="submit"
                    class="btn btn-accent"><?= $editing ? 'Update Question' : 'Create Question'; ?></button>
            </div>
        </form>
    </div>
</div>
<script type="module" src="/js/question-form.js"></script>
<?php render_footer(true); ?>
