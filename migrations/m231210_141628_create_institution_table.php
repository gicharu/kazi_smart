<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%institution}}`.
 */
class m231210_141628_create_institution_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%institution}}', [
            'id' => $this->primaryKey(),
            'institution_id' => $this->string()->notNull()->unique(),
            'inst_type' => $this->bigInteger()->notNull(),
            'name' => $this->string()->notNull(),
            'description' => $this->text(),
            'location' => $this->text(),
            'phone' => $this->string(50),
            'email' => $this->string(50),
            'address' => $this->string(50),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // Add foreign key
        $this->addForeignKey(
            'fk-institution-inst_type',
            '{{%institution}}',
            'inst_type',
            '{{%institution_type}}',
            'id',
        );

        // Add any other indexes, foreign keys, or constraints here.
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%institution}}');
    }
}
