<?php
use app\models\Post;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var Post $model */
/** @var array $action */
/** @var string $submitLabel */
/** @var int|null $likesCount */

$formId = $model->isNewRecord ? 'post-new' : 'post-edit-' . $model->id;
$deleteFormId = 'post-delete-' . $model->id;
$form = ActiveForm::begin([
    'id' => $formId,
    'action' => $action,
    'enableClientValidation' => false,
    'options' => ['class' => 'post-form'],
]);
?>
<?= $form->field($model, 'title')->textInput([
    'id' => $formId . '-title',
    'placeholder' => 'Заголовок',
    'maxlength' => Post::TITLE_LIMIT,
    'required' => true,
])->label('Заголовок', ['class' => 'visually-hidden']) ?>
<?= $form->field($model, 'content')->textarea([
    'id' => $formId . '-content',
    'placeholder' => 'Текст поста',
    'maxlength' => Post::CONTENT_LIMIT,
    'required' => true,
    'rows' => 4,
])->label('Текст поста', ['class' => 'visually-hidden']) ?>
<div class="post-form-footer">
    <?php if ($likesCount !== null): ?>
        <div class="post-card-likes">
            <span class="post-like" aria-hidden="true"></span>
            <span><span class="visually-hidden">Лайков: </span><?= $likesCount ?></span>
        </div>
    <?php endif; ?>
    <div class="post-form-actions">
        <?php if (!$model->isNewRecord): ?>
            <?= Html::submitButton('Удалить', ['class' => 'btn btn-secondary', 'form' => $deleteFormId]) ?>
        <?php endif; ?>
        <?= Html::submitButton($submitLabel, ['class' => 'btn btn-primary']) ?>
    </div>
</div>
<?php ActiveForm::end(); ?>
<?php if (!$model->isNewRecord): ?>
    <?= Html::beginForm(['delete', 'id' => $model->id], 'post', [
        'id' => $deleteFormId,
        'data-delete-confirm' => 'Удалить этот пост?',
        'hidden' => true,
    ]) ?>
    <?= Html::endForm() ?>
<?php endif; ?>
