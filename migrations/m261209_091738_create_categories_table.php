<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%categories}}`.
 */
class m261209_091738_create_categories_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%categories}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(191)->notNull()->unique(),
        ]);

        $this->batchInsert('{{%categories}}', ['name'], [
            ['IT'],
            ['HR'],
            ['Процессы'],
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%categories}}');
    }
}
