<?php

use yii\db\Migration;

/**
 * Class m241108_112411_alter_profile_and_user_table
 */
class m241108_112411_alter_profile_and_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
//        $this->dropColumn('{{%profile}}', 'first_name');
//        $this->dropColumn('{{%profile}}', 'surname');
        $this->alterColumn('{{%profile}}', 'phone_number', $this->string(15));
        $this->alterColumn('{{%user}}', 'status', $this->integer(6)->defaultValue(\app\models\User::STATUS_PROFILE));

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m241108_112411_alter_profile_and_user_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241108_112411_alter_profile_and_user_table cannot be reverted.\n";

        return false;
    }
    */
}
