<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%cart}}`.
 */
class m250926_171925_create_cart_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%cart}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->notNull()->defaultValue(1),
            'created_at' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        // Для SQLite внешние ключи не создаем, но добавляем индексы для оптимизации
        $this->createIndex('idx-cart-user_id', '{{%cart}}', 'user_id');
        $this->createIndex('idx-cart-product_id', '{{%cart}}', 'product_id');
        $this->createIndex('idx-cart-user_product', '{{%cart}}', ['user_id', 'product_id'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-cart-user_id', '{{%cart}}');
        $this->dropForeignKey('fk-cart-product_id', '{{%cart}}');
        $this->dropTable('{{%cart}}');
    }
}
