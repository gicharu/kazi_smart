<?php

use app\models\User;
use yii\db\Migration;

/**
 * Handles adding columns to table `{{%user}}`.
 */
class m240822_131500_add_columns_to_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(User::tableName(), 'first_name', $this->string(150)->after('user_id')->notNull());
        $this->addColumn(User::tableName(), 'last_name', $this->string(150)->after('first_name')->notNull());
        $this->addColumn(User::tableName(), 'gender', $this->string(20)->after('last_name')->notNull());
        $this->addColumn(User::tableName(), 'accept_terms', $this->boolean()->after('gender')->notNull());
        
        $this->dropColumn(User::tableName(), 'username');


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
    }
}
