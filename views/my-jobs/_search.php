<?php

use app\models\Jobs;
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\JobCategories;

/** @var yii\web\View $this */
/** @var app\models\search\JobsSearch $model */
/** @var yii\widgets\ActiveForm $form */

$categories = ArrayHelper::map(JobCategories::find()
    ->select('id, name')
    ->all(), 'id', 'name');

    $locations = ArrayHelper::map(Jobs::find()
    ->select('candidate_required_location')
    ->groupBy('candidate_required_location')->all(), 'candidate_required_location','candidate_required_location');
?>

<div class="jobs-search">
    <div class="container-fluid bg-success mb-5 wow fadeIn" data-wow-delay="0.1s" style="padding: 35px;">
        <div class="container">
            <div class="row g-2">
                <div class="col-md-10">
                    <?php $form = ActiveForm::begin([
                        'action' => ['jobs/index'],
                        'method' => 'get',
                        'options' => [
                            'class' => 'row g-2'
                        ]
                    ]); ?>
                    <div class="col-md-4">

                        <?= $form->field($model, 'title')->textInput(['placeholder' => 'Keyword'])->label(false) ?>
                    </div>
                    <div class="col-md-4">
                        <?php echo $form->field($model, 'job_category_id')
                            ->dropDownList($categories, ['prompt' => 'Select Category'])
                            ->label(false) ?>
                    </div>
                    <?php // echo $form->field($model, 'tags')       ?>

                    <?php // echo $form->field($model, 'job_type')       ?>

                    <?php // echo $form->field($model, 'published_on')       ?>

                    <div class="col-md-4">
                        <?php echo $form->field($model, 'candidate_required_location')
                            ->dropDownList($locations, ['prompt' => 'Select Location'])->label(false) ?>
                    </div>
                    <?php // echo $form->field($model, 'salary')       ?>

                    <?php // echo $form->field($model, 'description')       ?>

                    <?php // echo $form->field($model, 'created_at')       ?>

                    <?php // echo $form->field($model, 'updated_at')       ?>
                </div>
                <div class="form-group col-md-2">
                    <?= Html::submitButton('Search', ['class' => 'btn btn-dark border-0 w-100']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>