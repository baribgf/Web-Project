<?php

declare(strict_types=1);

return [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'quiz_platform',
        'user' => getenv('DB_USER') ?: 'bari',
        'pass' => getenv('DB_PASS') ?: 'baribgf',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name' => 'BariQuiz',
        'admin_session_key' => 'admin_id',
        'quiz_session_key' => 'quiz_context',
    ],
];
