<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Like;
use app\models\LoginForm;
use app\models\Post;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

class SiteController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'index' => ['GET'],
                    'login' => ['GET', 'POST'],
                    'logout' => ['POST'],
                ],
            ],
        ];
    }

    public function actions(): array
    {
        return ['error' => ['class' => ErrorAction::class]];
    }

    public function actionIndex(): string
    {
        $userId = Yii::$app->user->id;
        $likedPostIds = $userId === null ? [] : Like::find()->select('post_id')
            ->where(['user_id' => $userId])
            ->column();

        return $this->render('index', [
            'posts' => Post::findWithLikeCount()->all(),
            'userId' => $userId,
            'likedPosts' => array_fill_keys($likedPostIds, true),
        ]);
    }

    public function actionLogin(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load($this->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', ['model' => $model]);
    }

    public function actionLogout(): Response
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }
}
