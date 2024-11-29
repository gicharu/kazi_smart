<?php

namespace app\models;

use app\components\UuidBehavior;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "experience".
 *
 * @property int $id
 * @property string $experience_id
 * @property int $resume_id
 * @property string $organization_name
 * @property string $from
 * @property string $to
 * @property string|null $deliverables
 * @property string|null $skills
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Resume $resume
 */
class Experience extends \yii\db\ActiveRecord
{

    public function behaviors() {
        return [
            TimestampBehavior::class,
            [
                'class' => UuidBehavior::class,
                'uuidAttribute' => 'experience_id'
            ]
        ];
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'experience';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['experience_id', 'resume_id', 'organization_name', 'from', 'to'], 'required'],
            [['resume_id', 'created_at', 'updated_at'], 'integer'],
            [['from', 'to'], 'date', 'format' => 'php:m-Y'],
            ['to', 'date', 'maxString' => date('Y-m-d')],
            [['deliverables'], 'string'],
            ['skills', 'each', 'rule' => ['string']],
            [['experience_id'], 'string', 'max' => 255],
            [['organization_name'], 'string', 'max' => 200],
            [['experience_id'], 'unique'],
            [['resume_id'], 'exist', 'skipOnError' => true, 'targetClass' => Resume::class, 'targetAttribute' => ['resume_id' => 'id']],
        ];
    }

    public function beforeValidate() {
        $this->skills = json_encode($this->skills);
        return parent::beforeValidate();
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'experience_id' => 'Experience ID',
            'resume_id' => 'Resume ID',
            'organization_name' => 'Organization Name',
            'from' => 'From',
            'to' => 'To',
            'deliverables' => 'Deliverables',
            'skills' => 'Skills',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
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
