<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%product}}`.
 */
class m250926_171847_create_product_table extends Migration
{
    /**
     * {@inheritdoc}
     */
     public function safeUp()
    {
        $this->createTable('{{%product}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'description' => $this->text()->null(),
            'price' => $this->decimal(10, 2)->notNull(),
            'image' => $this->string(500)->null(),
            'stock' => $this->integer()->notNull()->defaultValue(0),
            'status' => $this->smallInteger()->notNull()->defaultValue(1),
            'created_at' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        // Добавляем тестовые товары
        $this->batchInsert('{{%product}}', 
            ['name', 'description', 'price', 'image', 'stock'], 
            [
                ['iPhone 14', 'Новый смартфон от Apple', 999.99, 'iphone14.jpg', 10],
                ['Samsung Galaxy S23', 'Флагман от Samsung', 899.99, 'galaxy_s23.jpg', 15],
                ['Xiaomi Redmi Note 12', 'Бюджетный смартфон', 299.99, 'redmi_note12.jpg', 20],
                ['MacBook Pro', 'Ноутбук для профессионалов', 1999.99, 'macbook_pro.jpg', 5],
                ['iPad Air', 'Планшет для творчества', 749.99, 'ipad_air.jpg', 8],
                ['Sony WH-1000XM4', 'Наушники с шумоподавлением', 349.99, 'sony_headphones.jpg', 12],
            ]
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%product}}');
    }
}
