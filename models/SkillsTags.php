<?php

namespace app\models;

use app\components\UuidBehavior;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "skills_tags".
 *
 * @property int $id
 * @property string $skill_id
 * @property string $name
 * @property string $slug
 * @property int|null $created_at
 * @property int|null $updated_at
 */
class SkillsTags extends \yii\db\ActiveRecord
{
    public function behaviors() {
        return [
            TimestampBehavior::class,
            [
                'class' => UuidBehavior::class,
                'uuidAttribute' => 'skill_id'
            ]
        ];
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'skills_tags';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['skill_id', 'name', 'slug'], 'required'],
            [['created_at', 'updated_at'], 'integer'],
            [['skill_id', 'name', 'slug'], 'string', 'max' => 255],
            [['skill_id'], 'unique'],
            [['slug'], 'unique', 'skipOnEmpty' => true]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'skill_id' => 'Skill ID',
            'name' => 'Name',
            'slug' => 'Slug',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
