<?php

namespace app\models;

use app\components\UuidBehaviour;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "resume".
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $resume_id
 * @property string $skills
 * @property string $summary
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Education[] $educations
 * @property Experience[] $experiences
 * @property User $user
 */
class Resume extends \yii\db\ActiveRecord
{

    public function behaviors() {
        return [
            TimestampBehavior::class,
            [
                'class' => UuidBehaviour::class,
                'uuidAttribute' => 'resume_id'
            ]
        ];
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'resume';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'skills', 'summary'], 'required'],
            [['user_id', 'created_at', 'updated_at'], 'integer'],
            [['skills', 'summary'], 'string'],
            [['resume_id'], 'string', 'max' => 255],
            [['user_id'], 'unique'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'resume_id' => 'Resume ID',
            'skills' => 'Skills',
            'summary' => 'Summary',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Educations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEducations()
    {
        return $this->hasMany(Education::class, ['resume_id' => 'id']);
    }

    /**
     * Gets query for [[Experiences]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExperiences()
    {
        return $this->hasMany(Experience::class, ['resume_id' => 'id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
