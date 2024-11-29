<?php

use app\models\Resume;
use yii\db\Migration;

/**
 * Class m240826_193134_alter_resume_table
 */
class m240826_193134_alter_resume_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn(Resume::tableName(), 'can_relocate', $this->string(5)->notNull());
        $this->alterColumn(Resume::tableName(), 'has_experience', $this->string(20));
        $this->alterColumn(Resume::tableName(), 'has_education', $this->string(20));


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240826_193134_alter_resume_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240826_193134_alter_resume_table cannot be reverted.\n";

        return false;
    }
    */
}
