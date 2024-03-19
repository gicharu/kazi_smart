<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%experience}}`.
 */
class m231210_143423_create_experience_table extends Migration
{
     /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%experience}}', [
            'id' => $this->primaryKey(),
            'experience_id' => $this->string(255)->notNull()->unique(),
            'resume_id' => $this->integer()->notNull(),
            'organization_name' => $this->string(200)->notNull(),
            'from' => $this->date()->notNull(),
            'to' => $this->date()->notNull(),
            'deliverables' => $this->text(),
            'skills' => $this->json(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer()
        ]);

        $this->addForeignKey(
            'fk_experience_resume',
            '{{%experience}}',
            'resume_id',
            '{{%resume}}',
            'id',
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_experience_resume', '{{%experience}}');
        $this->dropTable('{{%experience}}');
    }
}
