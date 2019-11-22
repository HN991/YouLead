<?php

use yii\db\Migration;

/**
 * Class m191122_054347_mentor_update
 */
class m191122_054347_mentor_update extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->addColumn('mentor', 'gender', $this->char(15));

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191122_054347_mentor_update cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191122_054347_mentor_update cannot be reverted.\n";

        return false;
    }
    */
}
