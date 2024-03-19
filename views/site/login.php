<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Sign In';
?>
<section>
    <div class="page-header min-vh-100">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
                    <div class="card card-plain">
                        <div class="card-header pb-0 text-start">
                            <h4 class="font-weight-bolder"><?= $this->title ?></h4>
                            <!-- <p class="mb-0">Enter your email and password to sign in</p> -->
                        </div>
                        <div class="card-body">
                            <?php $form = ActiveForm::begin([
                                'id' => 'login-form',
                                'fieldConfig' => [
                                    'template' => "{label}\n{input}\n{error}",
                                    'labelOptions' => ['class' => 'col-lg-1 col-form-label mr-lg-3'],
                                    'inputOptions' => ['class' => 'col-lg-3 form-control'],
                                    'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
                                ],
                            ]); ?>
                            <div class="mb-3">
                                <?= $form->field($model, 'email')
                                    ->textInput(['autofocus' => true, "placeholder" => "Email", 'class' => 'form-control form-control-lg'])
                                    ->label(false);
                                ?>

                                <!-- <input type="email" class="form-control form-control-lg" placeholder="Email" aria-label="Email"> -->
                            </div>
                            <div class="mb-3">
                                <?= $form->field($model, 'password')
                                    ->passwordInput(['class' => 'form-control form-control-lg', "placeholder" => "Password"])
                                    ->label(false)
                                ?>

                                <!-- <input type="email" class="form-control form-control-lg" placeholder="Password" aria-label="Password"> -->
                            </div>
                            <div class="form-check form-switch">
                                <!-- <input class="form-check-input" type="checkbox" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Remember me</label> -->
                                <?= $form->field($model, 'rememberMe')->checkbox([
                                    'template' => "<div class=\"custom-control custom-checkbox\">{input} {label}</div>\n<div class=\"col-lg-8\">{error}</div>",
                                ]) ?>
                            </div>
                            <div class="text-center">
                                <!-- <button type="button" class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0">Sign in</button> -->
                                <?= Html::submitButton('Login', ['class' => 'btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0', 'name' => 'login-button']) ?>

                            </div>
                            <?php ActiveForm::end(); ?>
                        </div>
                        <div class="card-footer text-center pt-0 px-lg-2 px-1">
                            <p class="mb-4 text-sm mx-auto">
                                Don't have an account?
                                <a href="/signup" class="text-primary text-gradient font-weight-bold">Sign up</a>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
                    <div class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden" style="background-image: url('https://raw.githubusercontent.com/creativetimofficial/public-assets/master/argon-dashboard-pro/assets/img/signin-ill.jpg');
          background-size: cover;">
                        <span class="mask bg-gradient-primary opacity-6"></span>
                        <h4 class="mt-5 text-white font-weight-bolder position-relative">"Attention is the new currency"</h4>
                        <p class="text-white position-relative">The more effortless the writing looks, the more effort the writer actually put into the process.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>