<?php

use yii\db\Migration;

/**
 * Class m231220_155029_init_rbac
 */
class m231220_155029_init_rbac extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = Yii::$app->authManager;
        $siteIndexPerm = $auth->createPermission('site/index');
        $siteIndexPerm->description = 'view site index';
        $auth->add($siteIndexPerm);

        $admin = $auth->createRole('admin');
        $auth->add($admin);
        $auth->addChild($admin, $siteIndexPerm);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $auth = Yii::$app->authManager;

        $auth->removeAll();
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231220_155029_init_rbac cannot be reverted.\n";

        return false;
    }
    */
}
