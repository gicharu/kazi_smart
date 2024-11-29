<?php

namespace app\controllers;

use app\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

class BaseController extends Controller
{

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        $controllerAction = "{$this->id}/{$this->action->id}";
        $profileIncomplete = array_keys(User::PROFILE_STATUS);
        $profileControllerActions = array_flip(['profile/index', 'skills/skills-list', 'institution/list']);
        if(!Yii::$app->user->isGuest && !isset($profileControllerActions[$controllerAction]) && isset($profileIncomplete[Yii::$app->user->identity->status])){
            Yii::$app->session->setFlash('warning', 'Complete your profile to get a better experience');
            return $this->redirect('/profile/index');
        }
        return true;
    }

    public function behaviors()
    {
        $module = $this->module->id;
        $controller = $this->id;
        $action = $this->action->id;
        $permission = "$controller/$action";
        $authManager = Yii::$app->authManager;
        // Get the roles assigned to the user
//        $roles = $authManager->getRolesByUser(\Yii::$app->user->getId());
//        $roles = $authManager->getRoles();
//        var_dump(Yii::$app->user->can($permission)); die;
        if ($module !== 'basic') {
            $permission = "$module/$controller/$action";
        }

        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => [$action],
                        'controllers' => [$controller],
////                      'rolesParams' => $permission,
////                      'matchCallback' => function($rule, $action) {
////                          var_dump($rule, $action); die;
////                      }
//                        'roles' => $roles
                    ]
                ]
            ]
        ];
    }
}
