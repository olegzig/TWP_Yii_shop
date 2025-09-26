<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user}}`.
 */
class m250926_171741_create_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string(255)->notNull()->unique(),
            'email' => $this->string(255)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'auth_key' => $this->string(32)->notNull(),
            'avatar' => $this->string(500)->null(),
            'role' => $this->string(20)->notNull()->defaultValue('user'),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
        
        // Админ
        $this->insert('{{%user}}', [
            'username' => 'admin',
            'email' => 'admin@shop.local',
            'password_hash' => Yii::$app->security->generatePasswordHash('admin123'),
            'auth_key' => Yii::$app->security->generateRandomString(),
            'role' => 'admin',
            'status' => 10,
        ]);

        // Создаем тестового пользователя (логин: user, пароль: user123)
        $this->insert('{{%user}}', [
            'username' => 'user',
            'email' => 'user@shop.local',
            'password_hash' => Yii::$app->security->generatePasswordHash('user123'),
            'auth_key' => Yii::$app->security->generateRandomString(),
            'role' => 'user',
            'status' => 10,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%user}}');
    }
}
