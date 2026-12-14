<?php

declare(strict_types=1);

return [
    'class' => yii\db\Connection::class,
    'dsn' => getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;port=3306;dbname=mini_blog',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => (string) getenv('DB_PASSWORD'),
    'charset' => 'utf8mb4',
];
