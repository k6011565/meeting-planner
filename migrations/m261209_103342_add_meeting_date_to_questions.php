<?php

use yii\db\Migration;

class m261209_103342_add_meeting_date_to_questions extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%questions}}', 'meeting_date', $this->date());
    }

    public function safeDown()
    {
        $this->dropColumn('{{%questions}}', 'meeting_date');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261209_103342_add_meeting_date_to_questions cannot be reverted.\n";

        return false;
    }
    */
}
