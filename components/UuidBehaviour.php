<?php 
namespace app\components;
use thamtech\uuid\helpers\UuidHelper;
use yii\behaviors\AttributeBehavior;
use yii\db\BaseActiveRecord;

class UuidBehaviour extends AttributeBehavior {
    public $uuidAttribute;

    public function init()
    {
        parent::init();

        if (empty($this->attributes)) {
            $this->attributes = [BaseActiveRecord::EVENT_BEFORE_VALIDATE => $this->uuidAttribute];
        }


        if (empty($this->uuidAttribute)) {
            throw new InvalidConfigException('"UuidAttribute" or property must be specified.');
        }
    }

    protected function getValue($event) {
        return UuidHelper::uuid();
    }
}