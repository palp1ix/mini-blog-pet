<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\models\Post[] $posts */
/** @var app\models\Post $newPost */
/** @var app\models\Post|null $invalidEdit */

$this->title = 'Мои посты';
$this->params['feedHeading'] = $this->title;
$this->params['isMyPosts'] = true;
?>
<div class="post-feed">
    <section class="post-card" aria-label="Новый пост">
        <?= $this->render('_form', [
            'model' => $newPost,
            'action' => ['create'],
            'submitLabel' => 'Добавить',
            'likesCount' => null,
        ]) ?>
    </section>

    <?php if ($posts === []): ?>
        <p>У вас пока нет опубликованных постов.</p>
    <?php endif; ?>

    <?php foreach ($posts as $post): ?>
        <?php $isInvalidEdit = $invalidEdit !== null && (int) $invalidEdit->id === (int) $post->id; ?>
        <article class="post-card" id="post-<?= (int) $post->id ?>">
            <?= $this->render('_form', [
                'model' => $isInvalidEdit ? $invalidEdit : $post,
                'action' => ['update', 'id' => $post->id],
                'submitLabel' => 'Сохранить',
                'likesCount' => $post->likesCount,
            ]) ?>
        </article>
    <?php endforeach; ?>
</div>
