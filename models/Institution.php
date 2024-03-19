<?php

namespace app\models;

use app\components\UuidBehaviour;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "institution".
 *
 * @property int $id
 * @property string $intitution_id
 * @property int $inst_type
 * @property string $name
 * @property string|null $description
 * @property string|null $location
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $address
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Education[] $educations
 * @property InstitutionType $instType
 */
class Institution extends \yii\db\ActiveRecord
{

    public function behaviors() {
        return [
            TimestampBehavior::class,
            [
                'class' => UuidBehaviour::class,
                'uuidAttribute' => 'institution_id'
            ]
        ];
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'institution';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['intitution_id', 'inst_type', 'name'], 'required'],
            [['inst_type', 'created_at', 'updated_at'], 'integer'],
            [['description', 'location'], 'string'],
            [['intitution_id'], 'string', 'max' => 255],
            [['name', 'phone', 'email', 'address'], 'string', 'max' => 50],
            [['intitution_id'], 'unique'],
            [['inst_type'], 'exist', 'skipOnError' => true, 'targetClass' => InstitutionType::class, 'targetAttribute' => ['inst_type' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'intitution_id' => 'Intitution ID',
            'inst_type' => 'Inst Type',
            'name' => 'Name',
            'description' => 'Description',
            'location' => 'Location',
            'phone' => 'Phone',
            'email' => 'Email',
            'address' => 'Address',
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
        return $this->hasMany(Education::class, ['institution_id' => 'id']);
    }

    /**
     * Gets query for [[InstType]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInstType()
    {
        return $this->hasOne(InstitutionType::class, ['id' => 'inst_type']);
    }
}
