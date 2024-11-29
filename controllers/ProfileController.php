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

        $selectedSkills = [];
        $selSkills = [];
        if (!empty($resume->skills)) {
            $selectedSkills = ArrayHelper::map(SkillsTags::find()
                ->select('id, name')
                ->where(['IN', 'id', $resume->skills])
                ->asArray()
                ->all(), 'id', 'name');

            foreach ($resume->skills as $skill) {
            $selSkills[$skill] = $selectedSkills[$skill];
        }
        }

//        print_r($selSkills); die;
        $resume->skills = $selSkills;
//        var_dump($selectedSkills); die;
        $experienceModel = $resume->resume_id ? Experience::findAll(['resume_id' => $resume->resume_id]) : new Experience();
        $educationModel = $resume->resume_id ? Education::findAll(['resume_id' => $resume->resume_id]) : new Education();

        if ($this->request->isPost) {
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                $result = true;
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
                        $experienceModel->resume_id = $resume->id;
                        $experience = array_fill(0, ($experienceCount - 1), $experienceModel);
                        ActiveRecord::loadMultiple($experience, $this->request->post(), 'Experience');
                        if (ActiveRecord::validateMultiple($experience)) {
                            foreach ($experience as $exp) {
                                $result = $exp->save();
                                User::updateStatus($userId, User::STATUS_EDUCATION);

                            }

                        }

                    }
                    $educationCount = count($this->request->post()['Education']);
                    if ($educationCount > 0) {
                        $educationModel->resume_id = $resume->id;
                        $education = array_fill(0, ($educationCount - 1), $educationModel);
                        ActiveRecord::loadMultiple($education, $this->request->post(), 'Education');
                        if (ActiveRecord::validateMultiple($education)) {
                            foreach ($education as $exp) {
                                $result = $exp->save();
                                User::updateStatus($userId, User::STATUS_ACTIVE);

                            }

                        }

                    }
                    if ($result) {
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', 'Profile saved successfully.');
                        return $this->redirect(['dashboard/index']);
                    }
                }


            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::error($e->getMessage(), __METHOD__);
                Yii::$app->session->setFlash('error', 'An error occurred while saving your profile, contact the administrator');
            }
        }

        $step = \Yii::$app->user->identity->status;

        return $this->render('index', compact('profile', 'resume',
            'experienceModel', 'educationModel', 'step', 'selectedSkills'));
    }

}
