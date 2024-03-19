<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%job_categories}}`.
 */
class m231210_142039_create_job_categories_table extends Migration
{
     /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%job_categories}}', [
            'id' => $this->primaryKey(),
            'job_categories_id' => $this->string(255)->notNull()->unique(),
            'name' => $this->string()->notNull(),
            'slug' => $this->string()->unique()->notNull(),
            'icon' => $this->string(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%job_categories}}');
    }
}
