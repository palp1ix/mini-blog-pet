<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Like;
use app\models\Post;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UnauthorizedHttpException;

class PostController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'except' => ['like'],
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'index' => ['GET'],
                    'create' => ['POST'],
                    'update' => ['POST'],
                    'delete' => ['POST'],
                    'like' => ['POST'],
                ],
            ],
        ];
    }

    public function beforeAction($action): bool
    {
        if ($action->id === 'like') {
            $this->response->format = Response::FORMAT_JSON;
        }

        return parent::beforeAction($action);
    }

    public function actionIndex(): string
    {
        return $this->renderPosts(new Post());
    }

    public function actionCreate(): Response|string
    {
        $post = new Post();
        $post->user_id = Yii::$app->user->id;

        if ($post->load($this->request->post()) && $post->save()) {
            Yii::$app->session->setFlash('success', 'Пост опубликован.');
            return $this->redirect(['index']);
        }

        $this->response->statusCode = 422;
        return $this->renderPosts($post);
    }

    public function actionUpdate(int $id): Response|string
    {
        $post = $this->findOwnPost($id);

        if ($post->load($this->request->post()) && $post->save()) {
            Yii::$app->session->setFlash('success', 'Изменения сохранены.');
            return $this->redirect(['index', '#' => 'post-' . $id]);
        }

        $this->response->statusCode = 422;
        return $this->renderPosts(new Post(), $post);
    }

    public function actionDelete(int $id): Response
    {
        $this->findOwnPost($id)->delete();
        Yii::$app->session->setFlash('success', 'Пост удалён.');
        return $this->redirect(['index']);
    }

    /** @return array{count: int, liked: bool} */
    public function actionLike(int $id): array
    {
        $userId = Yii::$app->user->id;
        if ($userId === null) {
            throw new UnauthorizedHttpException('Войдите, чтобы поставить лайк.');
        }

        return Like::toggle($id, $userId);
    }

    private function findOwnPost(int $id): Post
    {
        $post = Post::findOne(['id' => $id, 'user_id' => Yii::$app->user->id]);
        if ($post === null) {
            throw new NotFoundHttpException('Пост не найден.');
        }

        return $post;
    }

    private function renderPosts(Post $newPost, ?Post $invalidEdit = null): string
    {
        return $this->render('index', [
            'posts' => Post::findWithLikeCount()->andWhere(['post.user_id' => Yii::$app->user->id])->all(),
            'newPost' => $newPost,
            'invalidEdit' => $invalidEdit,
        ]);
    }
}
