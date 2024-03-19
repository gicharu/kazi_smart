<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%skills_tags}}`.
 */
class m231210_144724_create_skills_tags_table extends Migration
{
   /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%skills_tags}}', [
            'id' => $this->primaryKey(),
            'skill_id' => $this->string(255)->notNull()->unique(),
            'name' => $this->string()->notNull(),
            'slug' => $this->string()->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer()
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%skills_tags}}');
    }
}
