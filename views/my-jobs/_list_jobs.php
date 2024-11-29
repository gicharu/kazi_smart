<?php

use kartik\helpers\Enum;
use yii\bootstrap5\Html;
use yii\helpers\Inflector;
use yii\helpers\Url;

?>

<div class="job-item bg-white p-4 mb-4">
    <div class="row g-4">
        <div class="col-sm-12 col-md-8 d-flex align-items-center">
            <img class="flex-shrink-0 img-fluid border rounded" src="<?= $model->company_logo ?>" alt=""
                style="width: 80px; height: 80px;">
            <div class="text-start ps-4">
                <h5 class="mb-3">
                    <?= Html::a($model->title, Url::to(['/job/' . $model->job_id]), ['class' => 'text-decoration-none text-black']) ?>
                </h5>
                <span class="text-truncate me-3 text-wrap"><i class="fa fa-map-marker-alt text-primary me-2"></i>
                    <?= $model->candidate_required_location ?>
                </span>
                <span class="text-truncate me-3"><i class="far fa-clock text-primary me-2"></i>
                    <?= $model->job_type != '' ? Inflector::humanize($model->job_type) : 'N/A'; ?>
                </span>
                <span class="text-truncate text-wrap me-0"><i class="far fa-money-bill-alt text-primary me-2"></i>
                    <?= $model->salary == '' ? 'N/A' : $model->salary ?>
                </span>
            </div>
        </div>
        <div class="col-sm-12 col-md-4 d-flex flex-column align-items-start align-items-md-end justify-content-center">
            <div class="d-flex mb-3">
                <a class="btn me-2 btn-success" data-method="post" href="<?= Url::to(['/my-jobs/add-to-cart/', 'jobId' => $model->job_id]) ?>">Apply for me</a>
                <a class="btn btn-primary" href="<?= $model->url ?>" target="_blank">Apply Now</a>
            </div>
            <?php
            $dateTime = new DateTime("@{$model->published_on}");
            // $today = new DateTime();
            // $duration = $today->diff($dateTime);
            ?>
            <small class="text-truncate"><i class="far fa-calendar-alt text-primary me-2"></i>
                <?= Enum::titleize(Enum::timeElapsed($dateTime->format('c'))) ?>
            </small>
        </div>
    </div>
</div>