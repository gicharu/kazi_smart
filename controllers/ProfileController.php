<?php

namespace app\controllers;

use app\models\Education;
use app\models\Experience;
use app\models\Profile;
use app\models\Resume;
use app\models\SkillsTags;
use app\models\User;
use Yii;
use yii\db\ActiveRecord;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;

class ProfileController extends BaseController
{

    public $layout = 'argon';

    public function actionIndex()
    {
        $userId = Yii::$app->user->id;
        $profile = Profile::findOne(['user_id' => $userId]) ?? new Profile();
        $resume = Resume::findOne(['user_id' => $userId]) ?? new Resume();


        $experienceModel = new Experience();
        $educationModel = new Education();
        if($resume->id) {
            $experienceArray = Experience::findAll(['resume_id' => $resume->id]);
            $educationArray = Education::findAll(['resume_id' => $resume->id]);
            if(!empty($experienceArray)) {
                $experienceModel = $experienceArray;
            }
            if(!empty($educationArray)) {
                $educationModel = $educationArray;
            }
        }

        if ($this->request->isPost) {
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                $profile->user_id = $userId;
                if ($profile->load($this->request->post()) && $profile->validate()) {
                    $result = $profile->save();
                    User::updateStatus($userId, User::STATUS_RESUME);
                }
                $resume->user_id = $userId;
                if ($resume->load($this->request->post()) && $resume->validate()) {
                    $result = $resume->save();
                    User::updateStatus($userId, User::STATUS_EXPERIENCE);

                    $experienceCount = count($this->request->post()['Experience']);
                    if ($experienceCount > 0) {
                        $expModel = new Experience();
                        $expModel->resume_id = $resume->id;
                        $experience = array_fill(0, $experienceCount, $expModel);
                        ActiveRecord::loadMultiple($experience, $this->request->post(), 'Experience');
                        if (ActiveRecord::validateMultiple($experience)) {
                            foreach ($experience as $exp) {
                                $result = $exp->save();

                            }
                            if ($result) {
                                User::updateStatus($userId, User::STATUS_EDUCATION);
                            }

                        }

                    }
                    $educationCount = count($this->request->post()['Education']);
                    if ($educationCount > 0) {
                        $eduModel = new Education();
                        $eduModel->resume_id = $resume->id;
                        $education = array_fill(0, $educationCount, $eduModel);
                        ActiveRecord::loadMultiple($education, $this->request->post(), 'Education');
//                        var_dump(ActiveRecord::validateMultiple($education), $education[0]->attributes, $education[0]->getErrors()); die;

                        if (ActiveRecord::validateMultiple($education)) {
                            foreach ($education as $exp) {
                                $result = $exp->save();

                            }

                        }

                    }
                    if ($result) {
                        $transaction->commit();
                        User::updateStatus($userId, User::STATUS_ACTIVE);
                        Yii::$app->session->setFlash('success', 'Profile saved successfully.');
                        return $this->redirect(['dashboard/index']);
                    }
                    throw new \Exception('Profile saving failed.');
                }


            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::error($e->getMessage(), __METHOD__);
                Yii::$app->session->setFlash('error', 'An error occurred while saving your profile, contact the administrator');
            }
        }


        $step = \Yii::$app->user->identity->status;

        return $this->render('index', compact('profile', 'resume',
            'experienceModel', 'educationModel', 'step'));
    }

}
