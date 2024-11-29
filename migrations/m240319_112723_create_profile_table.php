<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%profile}}`.
 */
class m240319_112723_create_profile_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%profile}}', [
            'id' => $this->primaryKey(),
            'profile_id' => $this->string()->notNull()->unique(),
            'first_name' => $this->string()->notNull(),
            'surname' => $this->string()->notNull(),
            'gender' => "ENUM('Male', 'Female') NOT NULL", // Define as ENUM type with check constraint
            'user_id' => $this->integer()->notNull(),
            'phone_number' => $this->integer(15),
            'city' => $this->string(20),
            'county' => $this->string(20),
            'country' => $this->string(20),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer()
        ]);

        // Add foreign key constraint
        $this->addForeignKey(
            'fk-profile-user_id',
            '{{%profile}}',
            'user_id',
            '{{%user}}', // Assuming the user table name is 'user'
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%profile}}');
    }
}
