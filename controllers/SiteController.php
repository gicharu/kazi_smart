<?php

namespace app\controllers;

use app\models\JobCategories;
use app\models\Jobs;
use app\models\search\JobsSearch;
use app\models\User;
use Yii;
use yii\db\Query;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\SignUpForm;
use yii\helpers\ArrayHelper;

class SiteController extends BaseController
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $categoriesWithCounts = (new Query())
            ->select(['jc.id', 'jc.icon', 'jc.name', 'COUNT(j.id) as job_count'])
            ->from(['jc' => JobCategories::tableName()])
            ->leftJoin(['j' => Jobs::tableName()], 'jc.id = j.job_category_id')
//            ->where(['>=', 'j.published_on', strtotime('-2 week')])
            ->groupBy(['jc.id', 'jc.name'])
            ->orderBy('RAND()')
            ->limit(8)
            ->all();
        $jobSearchModel = new JobsSearch();
        return $this->render('index', [
            'jobSearchModel' => $jobSearchModel,
            'categoriesWithCounts' => $categoriesWithCounts
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        $this->layout = 'plain';
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $route = 'dashboard/index';
            $status = Yii::$app->user->identity->status;
            if (isset(User::PROFILE_STATUS[$status])) {
                $route = ['profile/index', '#' => 'step-' . User::PROFILE_STATUS[$status]['step']];
                Yii::$app->session->setFlash('warning', 'Complete your profile to get a better experience');
            }

            return $this->redirect($route);
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionSignUp()
    {
        $this->layout = 'plain';
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new SignUpForm();
        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            
            return $this->redirect(['/site/login']);
        }

        $model->password = '';
        $model->confirm_password = '';
        return $this->render('signup', [
            'model' => $model,
        ]);

    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
//        $this->layout = 'argon';
        return $this->render('about');
    }
}
