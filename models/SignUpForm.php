<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * SignUpForm is the model behind the sign up form.
 *
 */
class SignUpForm extends Model
{

    public $first_name;
    public $last_name;

    public $email;

    public $gender;

    public $password;
    public $confirm_password;

    public $accept_terms;




    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['email', 'password', 'first_name', 'last_name', 'gender', 'confirm_password'], 'required'],
            ['accept_terms', 'required', 'requiredValue' => 1, 'message' => 'You must accept the terms and conditions'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email'],
            ['password', 'compare', 'compareAttribute' => 'confirm_password'],
        ];
    }

    public function signup()
    {
        if ($this->validate()) {
            $user = new User();
            $user->email = $this->email;
            $user->first_name = $this->first_name;
            $user->last_name = $this->last_name;
            $user->gender = $this->gender;
            $user->accept_terms = $this->accept_terms;
            $user->setPassword($this->password);
            $user->generateAuthKey();

            if ($user->save()) {
                $auth = Yii::$app->authManager;
                $authorRole = $auth->getRole('ROLE_USER');
                $auth->assign($authorRole, $user->getId());
                return true;
            }
            Yii::$app->session->setFlash('success', 'Error while signing up user please contact support');
            Yii::error($user->getErrors(), __METHOD__);
        }

        return false;
    }




}
