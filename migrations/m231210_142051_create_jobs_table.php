<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%jobs}}`.
 */
class m231210_142051_create_jobs_table extends Migration
{
   /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%jobs}}', [
            'id' => $this->primaryKey(),
            'job_id' => $this->string(255)->notNull()->unique(),
            'local_id' => $this->string(255),
            'title' => $this->string(),
            'url' => $this->string(),
            'company_name' => $this->string(),
            'company_logo' => $this->string(),
            'job_category_id' => $this->integer(),
            'tags' => $this->json(),
            'job_type' => $this->string(),
            'published_on' => $this->integer(),
            'candidate_required_location' => $this->string(),
            'salary' => $this->string(),
            'description' => 'LONGTEXT',
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->createIndex(
            'idx-jobs-job_category_id',
            '{{%jobs}}',
            'job_category_id'
        );

        $this->addForeignKey(
            'fk-jobs-job_category_id',
            '{{%jobs}}',
            'job_category_id',
            '{{%job_categories}}',
            'id',
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-jobs-job_category_id', '{{%jobs}}');
        $this->dropIndex('idx-jobs-job_category_id', '{{%jobs}}');
        $this->dropTable('{{%jobs}}');
    }
}
