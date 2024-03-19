<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%education}}`.
 */
class m231210_143001_create_education_table extends Migration
{
   /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%education}}', [
            'id' => $this->primaryKey(),
            'education_id' => $this->string(255)->notNull()->unique(),
            'resume_id' => $this->integer()->notNull(),
            'institution_id' => $this->integer(),
            'from' => $this->date()->notNull(),
            'to' => $this->date()->notNull(),
            'fos' => $this->string(100),
            'level' => $this->string(100),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer()
        ]);

        $this->addForeignKey(
            'fk_education_resume',
            '{{%education}}',
            'resume_id',
            '{{%resume}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_education_institution',
            '{{%education}}',
            'institution_id',
            '{{%institution}}',
            'id',
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_education_resume', '{{%education}}');
        $this->dropForeignKey('fk_education_institution', '{{%education}}');
        $this->dropTable('{{%education}}');
    }
}
