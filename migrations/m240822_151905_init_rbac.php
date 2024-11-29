<?php

use yii\db\Migration;

/**
 * Class m240822_151905_init_rbac
 */
class m240822_151905_init_rbac extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        $user = $auth->createRole('ROLE_USER');
        $auth->add($user);
        $manager = $auth->createRole('ROLE_MANAGER');
        $auth->add($manager);
        $admin = $auth->createRole('ROLE_ADMIN');
        $auth->add($admin);


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240822_151905_init_rbac cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240822_151905_init_rbac cannot be reverted.\n";

        return false;
    }
    */
}
