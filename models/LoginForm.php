<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model
{
    public $email = '';
    public $password = '';
    private ?User $user = null;

    public function rules(): array
    {
        return [
            ['email', 'filter', 'filter' => static fn ($value) => is_string($value) ? trim($value) : null],
            ['password', 'filter', 'filter' => static fn ($value) => is_string($value) ? $value : null],
            [['email', 'password'], 'required'],
            ['email', 'string', 'max' => 254],
            ['email', 'email'],
            ['password', 'validatePassword'],
        ];
    }

    public function attributeLabels(): array
    {
        return ['email' => 'Email', 'password' => 'Пароль'];
    }

    public function validatePassword(string $attribute): void
    {
        if ($this->hasErrors('email')) {
            return;
        }

        $this->user = User::findOne(['email' => $this->email]);

        if (
            $this->user === null
            || strlen($this->password) > 72
            || str_contains($this->password, "\0")
            || !Yii::$app->security->validatePassword($this->password, $this->user->password_hash)
        ) {
            $this->addError($attribute, 'Неверный email или пароль.');
        }
    }

    public function login(): bool
    {
        return $this->validate() && Yii::$app->user->login($this->user);
    }
}
