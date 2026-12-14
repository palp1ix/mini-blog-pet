<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveRecord;
use yii\db\Connection;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class Like extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%likes}}';
    }

    /** @return array{count: int, liked: bool} */
    public static function toggle(int $postId, int $userId): array
    {
        return static::getDb()->transaction(static function (Connection $db) use ($postId, $userId): array {
            $authorId = $db->createCommand(
                'SELECT [[user_id]] FROM {{%posts}} WHERE [[id]] = :id FOR UPDATE',
                [':id' => $postId],
            )->queryScalar();

            if ($authorId === false) {
                throw new NotFoundHttpException('Пост не найден.');
            }

            if ((int) $authorId === $userId) {
                throw new ForbiddenHttpException('Свой пост нельзя лайкнуть.');
            }

            $key = ['post_id' => $postId, 'user_id' => $userId];
            $liked = static::deleteAll($key) === 0;
            if ($liked) {
                $db->createCommand()->insert(static::tableName(), $key)->execute();
            }

            return [
                'count' => (int) static::find()->where(['post_id' => $postId])->count(),
                'liked' => $liked,
            ];
        });
    }
}
