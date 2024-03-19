<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%jobs_applied}}`.
 */
class m231210_143819_create_jobs_applied_table extends Migration
{
      /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%jobs_applied}}', [
            'id' => $this->primaryKey(),
            'job_id' => $this->integer()->notNull()->unique(),
            'user_id' => $this->integer()->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer()
        ]);

        $this->createIndex('idx-jobs_applied-job_id', '{{%jobs_applied}}', 'job_id');
        $this->createIndex('idx-jobs_applied-user_id', '{{%jobs_applied}}', 'user_id');

        $this->addForeignKey('fk-jobs_applied-job_id', '{{%jobs_applied}}', 'job_id', '{{%jobs}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-jobs_applied-user_id', '{{%jobs_applied}}', 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%jobs_applied}}');
    }
}
