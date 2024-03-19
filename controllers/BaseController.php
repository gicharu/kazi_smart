<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

class BaseController extends Controller
{

    public function behaviors()
    {
        $module = $this->module->id;
        $controller = $this->id;
        $action = $this->action->id;
        $permission = "$controller/$action";
        $authManager = Yii::$app->authManager;

        // Get the roles assigned to the user
        $roles = $authManager->getRolesByUser(\Yii::$app->user->getId());
        // var_dump($roles);
        // die;
        if ($module !== 'basic') {
            $permission = "$module/$controller/$action";
        }
        return [
            // 'access' => [
            //     'class' => AccessControl::class,
            //     'rules' => [
            //         'allow' => true,
            //         // 'rolesParams' => $permission,
            //         // 'matchCallback' => function($rule, $action) {
            //         //     var_dump($rule, $action); die;
            //         // }
            //     ]
            // ]
        ];
    }
}
