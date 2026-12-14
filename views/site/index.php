<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Post[] $posts */
/** @var int|null $userId */
/** @var array<int, bool> $likedPosts */

$this->title = 'Все посты';
$this->params['feedHeading'] = 'Посты';
?>
<?php if ($posts === []): ?>
    <p>Пока нет опубликованных постов.</p>
<?php endif; ?>

<div class="post-feed">
<?php foreach ($posts as $post): ?>
    <?php $canLike = $userId !== null && $userId !== (int) $post->user_id; ?>
    <article class="post-card">
        <h2><?= Html::encode($post->title) ?></h2>
        <p class="post-card-content"><?= nl2br(Html::encode($post->content)) ?></p>
        <div class="post-card-likes">
            <?php if ($canLike): ?>
                <?= Html::button('', [
                    'aria-label' => 'Нравится',
                    'aria-pressed' => isset($likedPosts[$post->id]) ? 'true' : 'false',
                    'data-like-url' => Url::to(['/post/like', 'id' => $post->id]),
                    'class' => 'post-like',
                ]) ?>
            <?php else: ?>
                <span class="post-like" aria-hidden="true"></span>
            <?php endif; ?>
            <span aria-live="polite"><span class="visually-hidden">Лайков: </span><span data-like-count><?= $post->likesCount ?></span></span>
        </div>
        <?php if ($canLike): ?>
            <p class="post-like-message" data-like-message role="status" hidden></p>
        <?php endif; ?>
    </article>
<?php endforeach; ?>
</div>
