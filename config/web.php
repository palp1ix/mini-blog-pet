<?php

declare(strict_types=1);

return [
    'id' => 'mini-blog',
    'name' => 'Мини-блог',
    'language' => 'ru-RU',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => 32189371987389,
        ],
        'user' => [
            'identityClass' => app\models\User::class,
            'loginUrl' => ['site/login'],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'log' => [
            'targets' => [
                [
                    'class' => yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                    'logVars' => [],
                ],
            ],
        ],
        'db' => require __DIR__ . '/db.php',
    ],
];
