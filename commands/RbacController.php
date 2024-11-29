<?php

namespace app\commands;

use app\models\User;
use Yii;
use yii\base\Exception;

class RbacController extends \yii\console\Controller
{
    /**
     * @throws Exception
     */
    public function actionInit()
    {
        $auth = Yii::$app->authManager;
        $profileIndex = $auth->createPermission('profile/index');
        $profileIndex->description = 'Create, read and update profiles';
        $auth->add($profileIndex);
        $userRole = $auth->getRole('ROLE_USER');
        $auth->addChild($userRole, $profileIndex);


    }
}
