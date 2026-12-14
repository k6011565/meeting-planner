<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%users}}`.
 */
class m261209_091731_create_users_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(191)->notNull(),
            'email' => $this->string(191)->notNull()->unique(),
            'password' => $this->string()->notNull(),
            'role' => $this->string(20)->notNull()->defaultValue('employee'),
            'auth_key' => $this->string(32),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%users}}');
    }
}
