<?php

declare(strict_types=1);

use yii\db\Migration;

class m261211_000001_create_blog_tables extends Migration
{
    public function up(): void
    {
        $options = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'email' => $this->string(254)->notNull(),
            'password_hash' => $this->string()->notNull(),
            'auth_key' => $this->string(32)->notNull(),
        ], $options);
        $this->createIndex('uq_users_email', '{{%users}}', 'email', true);

        $this->createTable('{{%posts}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
            'content' => $this->text()->notNull(),
        ], $options);
        $this->createIndex('idx_posts_user', '{{%posts}}', 'user_id');
        $this->addForeignKey('fk_posts_user', '{{%posts}}', 'user_id', '{{%users}}', 'id', 'CASCADE');

        $this->createTable('{{%likes}}', [
            'post_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'PRIMARY KEY (post_id, user_id)',
        ], $options);
        $this->createIndex('idx_likes_user', '{{%likes}}', 'user_id');
        $this->addForeignKey('fk_likes_post', '{{%likes}}', 'post_id', '{{%posts}}', 'id', 'CASCADE');
        $this->addForeignKey('fk_likes_user', '{{%likes}}', 'user_id', '{{%users}}', 'id', 'CASCADE');
    }

    public function down(): void
    {
        $this->dropTable('{{%likes}}');
        $this->dropTable('{{%posts}}');
        $this->dropTable('{{%users}}');
    }
}
