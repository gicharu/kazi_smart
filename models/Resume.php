<?php

namespace app\models;

use app\components\UuidBehavior;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

/**
 * This is the model class for table "resume".
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $resume_id
 * @property string $skills
 * @property string $summary
 * @property int $can_relocate 
 * @property int|null $has_experience 
 * @property int|null $has_education
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Education[] $educations
 * @property Experience[] $experiences
 * @property User $user
 */
class Resume extends \yii\db\ActiveRecord
{
    public $skillArray;

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            [
                'class' => UuidBehavior::class,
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

    public function beforeValidate() {
//        var_dump($this->attributes, $_POST); die;
        $this->skills = Json::encode($this->skills);
        return parent::beforeValidate();
    }

    public function afterFind(): void
    {
        parent::afterFind();
        $this->skills = Json::decode(Json::decode($this->skills));
        $selSkills = [];
        if (!empty($this->skills)) {
            $selectedSkills = ArrayHelper::map(SkillsTags::find()
                ->select('id, name')
                ->where(['IN', 'id', $this->skills])
                ->asArray()
                ->all(), 'id', 'name');

            foreach ($this->skills as $skill) {
                $selSkills[$skill] = $selectedSkills[$skill];
            }
        }
        $this->skillArray = $selSkills;
//        var_dump($this->skills); die;
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'skills', 'summary', 'can_relocate'], 'required'],
            [['user_id', 'created_at', 'updated_at'], 'integer'],
            [['summary'], 'string'],
            [['has_experience', 'has_education', 'can_relocate'], 'string', 'max' => 20],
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
            'can_relocate' => 'Can Relocate',
            'has_experience' => 'Has Experience',
            'has_education' => 'Has Education',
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
