<?php

namespace app\models;

use app\components\UuidBehaviour;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "institution_type".
 *
 * @property int $id
 * @property string $institution_type_id
 * @property int $name
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Institution[] $institutions
 */
class InstitutionType extends \yii\db\ActiveRecord
{

    public function behaviors() {
        return [
            TimestampBehavior::class,
            [
                'class' => UuidBehaviour::class,
                'uuidAttribute' => 'institution_type_id'
            ]
        ];
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'institution_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['institution_type_id', 'name'], 'required'],
            [['name', 'created_at', 'updated_at'], 'integer'],
            [['institution_type_id'], 'string', 'max' => 255],
            [['institution_type_id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'institution_type_id' => 'Institution Type ID',
            'name' => 'Name',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Institutions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInstitutions()
    {
        return $this->hasMany(Institution::class, ['inst_type' => 'id']);
    }
}
