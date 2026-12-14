<?php

declare(strict_types=1);

use app\assets\AppAsset;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $content */

AppAsset::register($this);
$this->registerCsrfMetaTags();
$user = Yii::$app->user;
$success = Yii::$app->session->getFlash('success');
$feedHeading = $this->params['feedHeading'] ?? null;
$isMyPosts = $this->params['isMyPosts'] ?? false;
$isLogin = $this->params['isLogin'] ?? false;
$bodyClass = $isLogin ? 'login-page' : ($feedHeading === null ? null : 'post-feed-page');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="<?= Html::encode(Yii::$app->charset) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title . ' — ' . Yii::$app->name) ?></title>
    <?php $this->head() ?>
</head>
<?= Html::beginTag('body', ['class' => $bodyClass]) ?>
<?php $this->beginBody() ?>
<?php if (!$isLogin): ?>
<header>
    <?php if ($feedHeading !== null): ?>
        <h1><?= Html::encode($feedHeading) ?></h1>
    <?php endif; ?>
    <nav class="header" aria-label="Основная навигация">
        <?php if ($feedHeading === null): ?>
            <?= Html::a('Главная', ['/site/index']) ?>
        <?php endif; ?>
        <?php if ($user->isGuest): ?>
            <?= Html::a('Войти', ['/site/login'], ['class' => 'btn btn-primary header-login']) ?>
        <?php else: ?>
            <?= Html::a($isMyPosts ? 'Все посты' : 'Мои посты', [
                $isMyPosts ? '/site/index' : '/post/index',
            ], ['class' => 'btn btn-secondary']) ?>
            <?= Html::beginForm(['/site/logout'], 'post') ?>
            <?= Html::submitButton('Выйти', ['class' => 'btn btn-primary']) ?>
            <?= Html::endForm() ?>
        <?php endif; ?>
    </nav>
</header>
<?php endif; ?>
<main>
    <?php if ($success !== null): ?>
        <p role="status"><?= Html::encode($success) ?></p>
    <?php endif; ?>
    <?= $content ?>
</main>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
