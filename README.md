# Мини-блог

Из корня проекта, нужен Docker Compose.

```bash
export DB_PASSWORD=mini_blog_local
docker compose up -d --wait
docker compose exec -w /app php composer install --no-dev
docker compose exec -w /app php php yii migrate --interactive=0
```

http://localhost:8000

Если база уже запускалась, укажи тот же пароль MySQL, что и в первый раз.

Для входа добавь тестового пользователя `test@example.com` с паролем `test12345`.

```bash
docker compose exec -T -w /app php php <<'PHP'
<?php
require 'vendor/autoload.php';
require 'vendor/yiisoft/yii2/Yii.php';
new yii\console\Application(require 'config/console.php');

$user = new app\models\User();
$user->email = 'test@example.com';
$user->password_hash = Yii::$app->security->generatePasswordHash('test12345');
$user->auth_key = Yii::$app->security->generateRandomString();
if (!$user->save()) {
    fwrite(STDERR, implode("\n", $user->getFirstErrors()) . "\n");
    exit(1);
}
PHP
```
