<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%certificates}}`.
 */
class m240321_174420_create_certificates_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%certificates}}', [
            'id' => $this->primaryKey(),
            'resume_id' => $this->integer()->notNull(),
            'course_name' => $this->string(255)->notNull(),
            'document' => $this->string(255)->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer()
        ]);

        $this->addForeignKey(
            'fk_certificates_resume',
            '{{%certificates}}',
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
        $this->dropForeignKey('fk_certificates_resume', '{{%certificates}}');
        $this->dropTable('{{%certificates}}');    }
}
