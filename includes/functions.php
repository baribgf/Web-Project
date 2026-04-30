<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function app_name(): string
{
    global $config;
    return $config['app']['name'];
}

function quiz_session_key(): string
{
    global $config;
    return $config['app']['quiz_session_key'];
}

function normalize_username(string $username): string
{
    $username = trim($username);
    $username = preg_replace('/\s+/', ' ', $username) ?? '';
    return mb_substr($username, 0, 100);
}

function get_setting(string $key, string $fallback = ''): string
{
    $stmt = db()->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $stmt->execute(['key' => $key]);
    $value = $stmt->fetchColumn();

    return $value !== false ? (string) $value : $fallback;
}

function set_setting(string $key, string $value): void
{
    $stmt = db()->prepare(
        'INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    $stmt->execute(['key' => $key, 'value' => $value]);
}

function get_quiz_question_count(): int
{
    $count = (int) get_setting('quiz_question_count', '15');
    return max(1, min(100, $count));
}

function fetch_random_question_ids(int $count): array
{
    $stmt = db()->prepare('SELECT id FROM questions ORDER BY RAND() LIMIT :count');
    $stmt->bindValue(':count', $count, PDO::PARAM_INT);
    $stmt->execute();
    return array_map(static fn ($row) => (int) $row['id'], $stmt->fetchAll());
}

function fetch_questions_with_answers(array $questionIds): array
{
    if ($questionIds === []) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($questionIds), '?'));

    $sql = "SELECT q.id AS question_id, q.question_text, q.type, c.name AS category_name,
                   a.id AS answer_id, a.answer_text, a.is_correct
            FROM questions q
            LEFT JOIN categories c ON c.id = q.category_id
            INNER JOIN answers a ON a.question_id = q.id
            WHERE q.id IN ($placeholders)
            ORDER BY FIELD(q.id, $placeholders), a.id";

    $stmt = db()->prepare($sql);
    $stmt->execute(array_merge($questionIds, $questionIds));

    $result = [];
    foreach ($stmt->fetchAll() as $row) {
        $qid = (int) $row['question_id'];
        if (!isset($result[$qid])) {
            $result[$qid] = [
                'id' => $qid,
                'text' => $row['question_text'],
                'type' => $row['type'],
                'category' => $row['category_name'],
                'answers' => [],
            ];
        }

        $result[$qid]['answers'][] = [
            'id' => (int) $row['answer_id'],
            'text' => $row['answer_text'],
            'is_correct' => (bool) $row['is_correct'],
        ];
    }

    return array_values($result);
}

function grade_attempt(array $questions, array $submittedAnswers): array
{
    $score = 0;
    $details = [];

    foreach ($questions as $question) {
        $qid = (int) $question['id'];
        $correctAnswerIds = [];

        foreach ($question['answers'] as $answer) {
            if ($answer['is_correct']) {
                $correctAnswerIds[] = (int) $answer['id'];
            }
        }

        sort($correctAnswerIds);

        $selected = $submittedAnswers[$qid] ?? [];
        if (!is_array($selected)) {
            $selected = [$selected];
        }

        $selected = array_values(array_unique(array_map('intval', $selected)));
        sort($selected);

        $isCorrect = $selected === $correctAnswerIds;
        if ($isCorrect) {
            $score++;
        }

        $details[] = [
            'question_id' => $qid,
            'selected' => $selected,
            'correct' => $correctAnswerIds,
            'is_correct' => $isCorrect,
        ];
    }

    return ['score' => $score, 'details' => $details];
}
