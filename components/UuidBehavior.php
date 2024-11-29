<?php
namespace app\components;
use thamtech\uuid\helpers\UuidHelper;
use yii\behaviors\AttributeBehavior;
use yii\db\BaseActiveRecord;
use yii\base\InvalidConfigException;

class UuidBehavior extends AttributeBehavior
{
    public $uuidAttribute;

    public $attribute;

    public $value;

    
    /**
     * init
     *
     * @return void
     * @throws \yii\base\InvalidConfigException
     */
    public function init()
    {
        parent::init();

        if (empty($this->attributes)) {
            $this->attributes = [BaseActiveRecord::EVENT_BEFORE_INSERT => $this->uuidAttribute];
        }


        if (empty($this->uuidAttribute)) {
            throw new InvalidConfigException('"UuidAttribute" or property must be specified.');
        }
    }

    // public function events()
    // {
    //     return [
    //         BaseActiveRecord::EVENT_BEFORE_INSERT => [$this->uuidAttribute],
    //     ];
    // }

    /**
     * Generates a UUID before saving the record.
     * @param \yii\base\ModelEvent $event
     */
    // public function beforeValidate($event)
    // {
    //     if ($this->owner->isNewRecord) {
    //         $this->owner->{$this->uuidAttribute} = $this->getValue();
    //     }
    // }



    protected function getValue($event)
    {
        
        return UuidHelper::uuid();

    }
}