<?php

namespace app\controllers;

use app\models\Jobs;
use app\models\search\JobsSearch;
use yii\web\NotFoundHttpException;
use yii2mod\cart\models\CartItemInterface;

class MyJobsController extends BaseController
{

    public $layout = 'argon';

    public function actionIndex()
    {
        $searchModel = new JobsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);

    }

    public function actionAddToCart($jobId) {
        $cart = \Yii::$app->cart;
        $job = Jobs::find()->select('id, title, job_id')->where(['job_id' => $jobId])->one();
        $cart->add($job);
        \Yii::$app->session->setFlash('success', 'Job added to cart successfully!');
        return $this->redirect($this->request->referrer);
    }

    public function actionCart()
    {
//        $cart = \Yii::$app->cart->clear();
//        $items = $cart->getItems();
//        foreach ($items as $item) {
//            // remove an item from the cart by its ID
//            $cart->remove($item->uniqueId);
//        }
        return $this->render('cart');
    }


    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionDelete($id)
    {
        $job = Jobs::findOne(['job_id' => $id]);
        \Yii::$app->cart->remove($job->id);
        \Yii::$app->session->setFlash('success', 'Job removed successfully');
        return $this->redirect($this->request->referrer);
    }

    protected function findModel($id)
    {
        if (($model = Jobs::findOne(['job_id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

}