<?php

namespace app\models;

use app\components\UuidBehaviour;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "job_categories".
 *
 * @property int $id
 * @property string $job_categories_id
 * @property string $name
 * @property string $slug
 * @property string|null $icon
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Jobs[] $jobs
 */
class JobCategories extends \yii\db\ActiveRecord
{
    public function behaviors() {
        return [
            TimestampBehavior::class,
            [
                'class' => UuidBehaviour::class,
                'uuidAttribute' => 'job_categories_id'
            ]
        ];
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'job_categories';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['job_categories_id', 'name', 'slug'], 'required'],
            [['created_at', 'updated_at'], 'integer'],
            [['job_categories_id', 'name', 'slug', 'icon'], 'string', 'max' => 255],
            [['job_categories_id'], 'unique'],
            [['slug'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'job_categories_id' => 'Job Categories ID',
            'name' => 'Name',
            'slug' => 'Slug',
            'icon' => 'Icon',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Jobs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJobs()
    {
        return $this->hasMany(Jobs::class, ['job_category_id' => 'id']);
    }
}
