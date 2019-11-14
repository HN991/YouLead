<?php

use yii\db\Migration;

/**
 * Class m191113_105002_default_dbs
 */
class m191113_105002_default_dbs extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            // http://stackoverflow.com/questions/766809/whats-the-difference-between-utf8-general-ci-and-utf8-unicode-ci
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('mentor', array(
            'id' => $this->primaryKey(11),
            'name' => $this->string(250),
            'details' => $this->text(),
            'interest' => $this->text(),
            
            'available_mon' => $this->integer(1),
            'available_tue' => $this->integer(1),
            'available_wed' => $this->integer(1),
            'available_thu' => $this->integer(1),
            'available_fri' => $this->integer(1),
            'available_sat' => $this->integer(1),
            'available_sun' => $this->integer(1),
            'available_start' => $this->string(250),
            'available_end' => $this->string(250),

            'email' => $this->string(250),
            'phone' => $this->string(12),
            'meet_mentee' => $this->integer(1)->defaultValue(0),

            'blocked' => $this->integer(1)->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->null(),
        ), $tableOptions);

        $this->createTable('mentee', array(
            'id' => $this->primaryKey(11),
            'name' => $this->string(250),
            'age' => $this->integer(),
            'address' => $this->text(),

            'nic' => $this->string(),
            'pv' => $this->string(),
            
            'company' => $this->string(),
            'employees_count' => $this->integer(),

            'fb' => $this->string(250),
            'ln' => $this->string(250),
            'tw' => $this->string(250),

            'email' => $this->string(250),
            'phone' => $this->string(12),
            
            'blocked' => $this->integer(1)->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->null(),
        ), $tableOptions);

        $this->createTable('connection', array(
            'id' => $this->primaryKey(11),
            'mentor' => $this->integer(),
            'mentee' => $this->integer(),
            'status' => $this->string(),
            'connect_date' => $this->string(30),
            'remark' => $this->text(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->null(),
        ), $tableOptions);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropTable('mentor') && $this->dropTable('mentee') && $this->dropTable('connection');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191113_105002_default_dbs cannot be reverted.\n";

        return false;
    }
    */
}
