<?php

namespace app\models;

use app\components\UuidBehavior;
use Yii;
use yii\behaviors\TimestampBehavior;


/**
 * This is the model class for table "profile".
 *
 * @property int $id
 * @property string $profile_id
 * @property string $first_name
 * @property string $surname
 * @property int $user_id
 * @property int|null $phone_number
 * @property string|null $city
 * @property string|null $county
 * @property string|null $country
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property User $user
 */
class Profile extends \yii\db\ActiveRecord
{
    public $primaryKey = 'id';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'profile';
    }

    public function behaviors() { 
        return [ 
            TimestampBehavior::class, 
            [ 
                'class' => UuidBehavior::class, 
                'uuidAttribute' => 'profile_id' 
            ] 
        ]; 
    }



    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['city', 'county', 'country', 'phone_number', 'user_id'], 'required'],
            [['user_id', 'created_at', 'updated_at'], 'integer'],
            [['profile_id'], 'string', 'max' => 255],
            ['phone_number', 'match', 'pattern' => '/^(\+254|0)[1-9]\d{8}$/'],
            [['city', 'county', 'country'], 'string', 'max' => 20],
            [['profile_id'], 'unique'],
            ['user_id', 'default', 'value' => Yii::$app->user->id],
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
            'profile_id' => 'Profile ID',
            'gender' => 'Gender',
            'user_id' => 'User ID',
            'phone_number' => 'Phone Number',
            'city' => 'City',
            'county' => 'County',
            'country' => 'Country',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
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
