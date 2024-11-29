<?php

use app\components\ZHtml;
use kartik\helpers\Enum;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Jobs $model */

$this->title = $model->company_name;
$this->params['breadcrumbs'][] = ['label' => 'Jobs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
    <div class="card mb-4">
        <!--    --><?php //= $this->render('_header', ['model' => $model]); ?>
        <!-- <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p> -->

        <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container">
                <div class="row gy-5 gx-4">
                    <div class="col-lg-8">
                        <div class="d-flex align-items-center mb-5">
                            <img class="flex-shrink-0 img-fluid border rounded" src="<?= $model->company_logo ?>" alt=""
                                 style="width: 80px; height: 80px;">
                            <div class="text-start ps-4">
                                <h3 class="mb-3">
                                    <?= $model->title ?>
                                </h3>
                                <span class="text-truncate me-3"><i class="fa fa-map-marker-alt text-primary me-2"></i>
                                <?= $model->candidate_required_location ?>
                            </span>
                                <span class="text-truncate me-3"><i class="far fa-clock text-primary me-2"></i>
                                <?= Enum::titleize($model->job_type) ?>
                            </span>
                                <span class="text-truncate me-0"><i class="far fa-money-bill-alt text-primary me-2"></i>
                                <?= $model->salary == '' ? 'N/A' : $model->salary ?>
                            </span>
                            </div>
                        </div>

                        <div class="mb-5">
                            <h4 class="mb-3">Job description</h4>
                            <div id="job-desc" class="col jd">
                                <?= ZHtml::cleanText($model->description) ?>
                            </div>
                        </div>

                        <div class="col-12">
                            <a class="btn btn-primary w-100" href="<?= $model->url ?>" target="_blank">Apply Now</a>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="bg-light rounded p-5 mb-4 wow slideInUp" data-wow-delay="0.1s">
                            <h4 class="mb-4">Job Summery</h4>
                            <p><i class="fa fa-angle-right text-primary me-2"></i>Published On:
                                <?= Yii::$app->formatter->asDate($model->published_on, 'medium') ?>
                            </p>
                            <p><i class="fa fa-angle-right text-primary me-2"></i>Company:
                                <?= $model->company_name ?>
                            </p>
                            <p><i class="fa fa-angle-right text-primary me-2"></i>Job Nature:
                                <?= Enum::titleize($model->job_type) ?>
                            </p>
                            <p><i class="fa fa-angle-right text-primary me-2"></i>Salary:
                                <?= $model->salary == '' ? 'N/A' : $model->salary ?>
                            </p>
                            <p><i class="fa fa-angle-right text-primary me-2"></i>Location:
                                <?= $model->candidate_required_location ?>
                            </p>
                            <!-- <p class="m-0"><i class="fa fa-angle-right text-primary me-2"></i>Date Line: 01 Jan, 2045</p> -->
                        </div>
                        <!-- <div class="bg-light rounded p-5 wow slideInUp" data-wow-delay="0.1s">
                            <h4 class="mb-4">Company Detail</h4>
                            <p class="m-0">Ipsum dolor ipsum accusam stet et et diam dolores, sed rebum sadipscing elitr
                                vero dolores. Lorem dolore elitr justo et no gubergren sadipscing, ipsum et takimata
                                aliquyam et rebum est ipsum lorem diam. Et lorem magna eirmod est et et sanctus et, kasd
                                clita labore.</p>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
$linkJs = <<<LJS
function openLinksInNewTab(elementId) {
    var textBlock = document.getElementById(elementId);
    var links = textBlock.getElementsByTagName('a');

    for (var i = 0; i < links.length; i++) {
        links[i].setAttribute('target', '_blank');
    }
}

// Call the function with the ID of the text block
openLinksInNewTab('job-desc');
LJS;

$this->registerJs($linkJs, $this::POS_END);