<?php

namespace app\models;

use app\components\UuidBehavior;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "education".
 *
 * @property int $id
 * @property string $education_id
 * @property int $resume_id
 * @property int|null $institution_id
 * @property string $from
 * @property string $to
 * @property string|null $fos
 * @property string|null $level
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Institution $institution
 * @property Resume $resume
 */
class Education extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'education';
    }

    public function behaviors() {
        return [
            TimestampBehavior::class,
            [
                'class' => UuidBehavior::class,
                'uuidAttribute' => 'education_id'
            ]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['institution_id', 'resume_id', 'from', 'to'], 'required'],
            [['resume_id', 'institution_id', 'created_at', 'updated_at'], 'integer'],
            [['from', 'to'], 'date', 'format' => 'php:d-m-Y'],
            [['fos', 'level'], 'string', 'max' => 100],
            [['education_id'], 'unique'],
            [['institution_id'], 'exist', 'skipOnError' => true, 'targetClass' => Institution::class, 'targetAttribute' => ['institution_id' => 'id']],
            [['resume_id'], 'exist', 'skipOnError' => true, 'targetClass' => Resume::class, 'targetAttribute' => ['resume_id' => 'id']],
        ];
    }

    public function beforeSave($insert): bool
    {
        $this->from = date('Y-m-d', strtotime($this->from));
        $this->to = date('Y-m-d', strtotime($this->to));
        return parent::beforeSave($insert);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'education_id' => 'Education ID',
            'resume_id' => 'Resume ID',
            'institution_id' => 'College / University',
            'from' => 'From',
            'to' => 'To',
            'fos' => 'Course',
            'level' => 'Level',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Institution]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInstitution()
    {
        return $this->hasOne(Institution::class, ['id' => 'institution_id']);
    }

    /**
     * Gets query for [[Resume]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResume()
    {
        return $this->hasOne(Resume::class, ['id' => 'resume_id']);
    }
}
