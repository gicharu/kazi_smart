<?php

/** @var yii\web\View $this */

use yii\bootstrap5\Breadcrumbs;
use yii\helpers\Html;

$this->title = 'About';
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Header Start -->
<div class="container-xxl py-5 bg-dark page-header-about mb-5">
    <div class="container my-5 pt-5 pb-4">
        <h1 class="display-3 text-white mb-3 animated slideInDown"><?= Html::encode($this->title) ?></h1>
        <?php if (!empty($this->params['breadcrumbs'])) : ?>
            <?= Breadcrumbs::widget([
                'links' => $this->params['breadcrumbs'],
                'options' => ['class' => 'text-uppercase'],
            ]) ?>
        <?php endif ?>
        </nav>
    </div>
</div>
<!-- Header End -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                <div class="row g-0 about-bg rounded overflow-hidden">
                    <div class="col-6 text-start">
                        <img class="img-fluid w-100" src="/img/about-1.jpg">
                    </div>
                    <div class="col-6 text-start">
                        <img class="img-fluid" src="/img/about-2.jpg" style="width: 85%; margin-top: 15%;">
                    </div>
                    <div class="col-6 text-end">
                        <img class="img-fluid" src="/img/about-3.jpg" style="width: 85%;">
                    </div>
                    <div class="col-6 text-end">
                        <img class="img-fluid w-100" src="/img/about-4.jpg">
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                <h1 class="mb-4">We Help To Get The Best Job And Find A Talent</h1>
                <div class="card-body">
                    <p>
                        Kazi Smart, your go-to online job board designed to simplify the job search and hiring process
                        for
                        candidates and employers alike. Our mission is to take the hassle out of job hunting by offering
                        a seamless
                        platform where opportunities and talent connect.
                    </p>
                    <p>
                        For job seekers, we offer an innovative service, allowing you to select jobs that match your
                        skills and let
                        us handle the application process on your behalf. With just a few clicks, we’ll submit tailored
                        applications
                        to your chosen roles, helping you focus on what matters most—preparing for your next career
                        move.
                    </p>
                    <p>
                        For employers, we provide a customized <strong>Candidate Match</strong> service, delivering a
                        curated list of top-tier
                        candidates who align with your specific requirements. Our specialized approach ensures you
                        receive only the
                        most relevant talent, saving you time and effort in your hiring process.
                    </p>
                    <p>
                        At Kazi Smart, we believe that finding the right job or candidate shouldn’t be a struggle. We’re
                        here to
                        make it easy, efficient, and effective. Let us help you take the next step—whether it’s finding
                        your dream
                        job or your next great hire.
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>

</div>