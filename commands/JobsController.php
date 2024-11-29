<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\commands;

use app\models\CronLog;
use app\models\JobCategories;
use app\models\Jobs;
use app\models\SkillsTags;
use Exception;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\Transaction;
use yii\helpers\ArrayHelper;
use yii\httpclient\Client;

/**
 * This command echoes the first argument that you have entered.
 *
 * This command is provided as an example for you to learn how to create console commands.
 *
 * @author Gicharu Njoroge
 * @since 1.0
 */
class JobsController extends Controller
{

    private Client $client;

    public function init()
    {
        $this->client = new Client(['baseUrl' => Yii::$app->params['remotiveURL']]);
    }

    public function actionIndex()
    {
        //$client = new Client(['baseUrl' => Yii::$app->params['remotiveURL']]);
        $this->saveCategories();
        $response = $this->client->createRequest()
            // ->setData([
            //     'limit' => '10',
            // ])
            ->send();

        if (!$response->isOk) {
            Yii::error("Error code {$response->statusCode} occurred while fetching jobs");
            Yii::error($response->data);
            return ExitCode::IOERR;
        }

        $jobsArray = $response->data['jobs'];
        $transaction = Yii::$app->db->beginTransaction();
        try {
            foreach ($jobsArray as $job) {
                $model = new Jobs();
                $model->setAttributes($job);
                $model->published_on = strtotime($job['publication_date']);
                $jobCategories = ArrayHelper::map(JobCategories::find()->select('id, name')->all(), 'name', 'id');
                $model->job_category_id = isset($jobCategories[$job['category']]) ?
                    $jobCategories[$job['category']] : null;
                $tags = $model->tags ?? [];
                $model->tags = json_encode($model->tags);
                // var_dump($model->attributes, $model->validate(), $model->getErrors());
                // die;
                $model->save();
                if (!empty($tags)) {
                    foreach ($tags as $tag) {
                        $tagModel = new SkillsTags();
                        $tagModel->name = $tag;
                        $tagModel->slug = strtolower($tag);
                        $tagModel->save();
                    }
                }
            }
            $transaction->commit();
            $logModel = new CronLog();
            $logModel->name = __METHOD__;
            $logModel->description = count($jobsArray) . ' jobs added/updated';
            $logModel->save();
        } catch (Exception $e) {
            Yii::error($e->getMessage(), __FILE__ . ' ' . __LINE__);
            $transaction->rollBack();
            $this->stderr('Error while importing jobs');
            return ExitCode::IOERR;

        }

        Yii::info("Jobs imported successfully");
        $this->stdout("Jobs imported succesfully \n");

        return ExitCode::OK;
    }

    private function saveCategories()
    {
        $response = $this->client
            ->get('categories')
            ->send();

        if (!$response->isOk) {
            Yii::error("Error code {$response->statusCode} occurred while fetching job categories");
            Yii::error($response->data);
            return ExitCode::IOERR;
        }
        $categoriesArray = $response->data['jobs'];
        $transaction = Yii::$app->db->beginTransaction();
        try {
            foreach ($categoriesArray as $category) {
                $model = new JobCategories();
                $model->setAttributes($category);
                //var_dump($model->attributes, $model->validate(), $model->getErrors()); die;
                $model->save();
            }
            $transaction->commit();

            $logModel = new CronLog();
            $logModel->name = __METHOD__;
            $logModel->description = count($categoriesArray) . ' categories added/updated';
            $logModel->save();
        } catch (Exception $e) {
            Yii::error($e->getMessage(), __FILE__ . ' ' . __LINE__);
            $transaction->rollBack();
            $this->stderr('Error while importing job categories');
            return ExitCode::IOERR;
        }

        Yii::info("Job categories imported successfully");
        $this->stdout("Job categories imported succesfully \n");

        return ExitCode::OK;
    }
}
