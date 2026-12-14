<?php

declare(strict_types=1);

return [
    'id' => 'mini-blog-console',
    'language' => 'ru-RU',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'app\\commands',
    'components' => [
        'db' => require __DIR__ . '/db.php',
    ],
];
