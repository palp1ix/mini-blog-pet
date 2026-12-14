<?php

declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */

$this->title = $name;
?>
<h1><?= Html::encode($name) ?></h1>
<p><?= Html::encode($message) ?></p>
<p><?= Html::a('Вернуться на главную', ['/site/index']) ?></p>
