<?php

namespace app\models;

use app\components\UuidBehavior;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii2mod\cart\models\CartItemInterface;

/**
 * This is the model class for table "jobs".
 *
 * @property int $id
 * @property string $job_id
 * @property string|null $local_id
 * @property string|null $title
 * @property string|null $url
 * @property string|null $company_name
 * @property string|null $company_logo
 * @property int|null $job_category_id
 * @property string|null $tags
 * @property string|null $job_type
 * @property int|null $published_on
 * @property string|null $candidate_required_location
 * @property string|null $salary
 * @property string|null $description
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property JobCategories $jobCategory
 * @property JobsApplied $jobsApplied
 */
class Jobs extends \yii\db\ActiveRecord implements CartItemInterface
{
    public function behaviors() {
        return [
            TimestampBehavior::class,
            [
                'class' => UuidBehavior::class,
                'uuidAttribute' => 'job_id'
            ]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jobs';
    }

    public function getPrice(): int
    {
        return 500;
    }

    public function getLabel()
    {
        return $this->title;
    }

    public function getUniqueId()
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['job_id'], 'required'],
            [['job_category_id', 'published_on', 'created_at', 'updated_at'], 'integer'],
            [['tags', 'description'], 'string'],
            [['job_id', 'local_id', 'title', 'url', 'company_name', 'company_logo', 'job_type', 'candidate_required_location', 'salary'], 'string', 'max' => 255],
            [['job_id'], 'unique'],
            [['job_category_id'], 'exist', 'skipOnError' => true, 'targetClass' => JobCategories::class, 'targetAttribute' => ['job_category_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'job_id' => 'Job ID',
            'local_id' => 'Local ID',
            'title' => 'Title',
            'url' => 'Url',
            'company_name' => 'Company Name',
            'company_logo' => 'Company Logo',
            'job_category_id' => 'Job Category ID',
            'tags' => 'Tags',
            'job_type' => 'Job Type',
            'published_on' => 'Published On',
            'candidate_required_location' => 'Candidate Required Location',
            'salary' => 'Salary',
            'description' => 'Description',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[JobCategory]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJobCategory()
    {
        return $this->hasOne(JobCategories::class, ['id' => 'job_category_id']);
    }

    /**
     * Gets query for [[JobsApplied]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJobsApplied()
    {
        return $this->hasOne(JobsApplied::class, ['job_id' => 'id']);
    }
}
