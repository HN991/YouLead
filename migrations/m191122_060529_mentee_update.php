<?php

use yii\db\Migration;

/**
 * Class m191122_060529_mentee_update
 */
class m191122_060529_mentee_update extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('mentee', 'about_business', $this->text());
        $this->addColumn('mentee', 'help_with', $this->text());
        $this->addColumn('mentee', 'special_requests', $this->text());
        $this->addColumn('mentee', 'gender', $this->char(15));

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191122_060529_mentee_update cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191122_060529_mentee_update cannot be reverted.\n";

        return false;
    }
    */
}
