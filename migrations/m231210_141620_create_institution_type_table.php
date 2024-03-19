<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%institution_type}}`.
 */
class m231210_141620_create_institution_type_table extends Migration
{
     /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%institution_type}}', [
            'id' => $this->primaryKey(),
            'institution_type_id' => $this->string(255)->notNull()->unique(),
            'name' => $this->integer()->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // Add any other indexes, foreign keys, or constraints here.
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%institution_type}}');
    }
}
