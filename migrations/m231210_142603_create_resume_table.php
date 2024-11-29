<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%resume}}`.
 */
class m231210_142603_create_resume_table extends Migration
{
   /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%resume}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull()->unique(),
            'resume_id' => $this->string(255),
            'skills' => $this->json()->notNull(),
            'summary' => $this->text()->notNull(),
            'can_relocate' => $this->boolean()->notNull(),
            'has_experience' => $this->boolean(),
            'has_education' => $this->boolean(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->addForeignKey(
            'fk_resume_user',
            '{{%resume}}',
            'user_id',
            '{{%user}}',
            'id',
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_resume_user', '{{%resume}}');
        $this->dropTable('{{%resume}}');
    }
}
