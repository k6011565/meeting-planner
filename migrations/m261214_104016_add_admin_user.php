<?php

use yii\db\Migration;

class m261214_104016_add_admin_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $exists = (new \yii\db\Query())
            ->from('{{%users}}')
            ->where(['email' => 'admin@test.ru'])
            ->exists();

        if (!$exists) {
            $this->insert('{{%users}}', [
                'name' => 'admin',
                'email' => 'admin@test.ru',
                'password' => Yii::$app->security->generatePasswordHash('admin123'),
                'role' => 'admin',
                'auth_key' => Yii::$app->security->generateRandomString(),
            ]);
        }
    }

    public function safeDown()
    {
        $this->delete('{{%users}}', ['email' => 'admin@test.ru']);
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261214_104016_add_admin_user cannot be reverted.\n";

        return false;
    }
    */
}
