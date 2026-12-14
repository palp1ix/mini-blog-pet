<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

$this->title = 'Вход';
$this->params['isLogin'] = true;
?>
<h1>Войдите в аккаунт</h1>
<p class="login-intro">Пожалуйста, введите вашу почту и пароль</p>

<?php $form = ActiveForm::begin([
    'enableClientValidation' => false,
    'options' => ['class' => 'login-form'],
]); ?>
<?= $form->field($model, 'email')->input('email', [
    'required' => true,
    'maxlength' => 254,
    'autocomplete' => 'username',
    'placeholder' => 'post@gmail.com',
])->label('Почта:') ?>
<?= $form->field($model, 'password')->passwordInput([
    'required' => true,
    'autocomplete' => 'current-password',
])->label('Пароль:') ?>
<?= Html::submitButton('Войти', ['class' => 'btn btn-primary']) ?>
<?= Html::a('Вернуться на главную', ['/site/index'], ['class' => 'btn btn-secondary']) ?>
<?php ActiveForm::end(); ?>
