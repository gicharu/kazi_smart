<?php

namespace app\controllers;

use app\controllers\BaseController;

class DashboardController extends BaseController
{

    public $layout = 'argon';

    public function actionIndex() {
        return $this->render('index');
    }

}