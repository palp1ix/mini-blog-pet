<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $content
 */
class Post extends ActiveRecord
{
    public const TITLE_LIMIT = 255;
    public const CONTENT_LIMIT = 10000;

    public int $likesCount = 0;

    public static function tableName(): string
    {
        return '{{%posts}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'content'], 'filter', 'filter' => static fn ($value) => is_string($value) ? trim($value) : null],
            [['title', 'content'], 'required'],
            ['title', 'string', 'max' => self::TITLE_LIMIT],
            ['content', 'string', 'max' => self::CONTENT_LIMIT],
        ];
    }

    public function attributeLabels(): array
    {
        return ['title' => 'Заголовок', 'content' => 'Содержание'];
    }

    public static function findWithLikeCount(): ActiveQuery
    {
        return static::find()
            ->alias('post')
            ->select([
                'post.*',
                'likesCount' => Like::find()->alias('reaction')
                    ->select(new Expression('COUNT(*)'))
                    ->where('[[reaction.post_id]] = [[post.id]]'),
            ])
            ->orderBy(['post.id' => SORT_DESC]);
    }
}
