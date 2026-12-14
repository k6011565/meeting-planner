<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%questions}}`.
 */
class m261209_091745_create_questions_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%questions}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'category_id' => $this->integer()->notNull(),
            'question_text' => $this->text()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-questions-user',
            '{{%questions}}', 'user_id',
            '{{%users}}', 'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-questions-category',
            '{{%questions}}', 'category_id',
            '{{%categories}}', 'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%questions}}');
    }
}
