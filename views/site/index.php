<?php

use yii\helpers\Url;

/** @var yii\web\View $this */

$this->title = 'Home';
?>
<div class="row">

    <!-- Carousel Start -->
    <div class="container-fluid p-0">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="/img/carousel-1.jpg" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                     style="background: rgba(43, 57, 64, .5);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-10 col-lg-8">
                                <h1 class="display-3 text-white animated slideInDown mb-4">Find The Perfect Job That You
                                    Deserved</h1>
                                <p class="fs-5 fw-medium text-white mb-4 pb-2">Vero elitr justo clita lorem. Ipsum dolor
                                    at sed stet sit diam no. Kasd rebum ipsum et diam justo clita et kasd rebum sea
                                    elitr.</p>
                                <a href="" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Search A
                                    Job</a>
                                <a href="" class="btn btn-secondary py-md-3 px-md-5 animated slideInRight">Find A
                                    Talent</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="/img/carousel-2.jpg" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                     style="background: rgba(43, 57, 64, .5);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-10 col-lg-8">
                                <h1 class="display-3 text-white animated slideInDown mb-4">Find The Best Startup Job
                                    That Fit You</h1>
                                <p class="fs-5 fw-medium text-white mb-4 pb-2">Vero elitr justo clita lorem. Ipsum dolor
                                    at sed stet sit diam no. Kasd rebum ipsum et diam justo clita et kasd rebum sea
                                    elitr.</p>
                                <a href="" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Search A
                                    Job</a>
                                <a href="" class="btn btn-secondary py-md-3 px-md-5 animated slideInRight">Find A
                                    Talent</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Search Start -->
    <?php
    echo $this->render('/jobs/_search', [
        'model' => $jobSearchModel
    ]);
    ?>
    <!-- Search End -->

    <!-- Category Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <h1 class="text-center mb-5 wow fadeInUp" data-wow-delay="0.1s">Explore By Category</h1>
            <div class="row g-4">
                <?php
                foreach ($categoriesWithCounts as $category) {
                    ?>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                        <a class="cat-item rounded p-4"
                           href="<?= Url::to(['jobs/index', "JobsSearch[job_category_id]" => $category['id']]) ?>">
                            <i class="fa fa-3x <?= $category['icon'] ?> text-primary mb-4"></i>
                            <h6 class="mb-3"><?= $category['name'] ?></h6>
                            <p class="mb-0"><?= $category['job_count'] ?> Vacancies</p>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <!-- Category End -->
    <!-- About Start -->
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
                    <p class="mb-4">Our online job board is designed to simplify the job search and hiring process for
                        candidates and employers alike. Our mission is to take the hassle out of job hunting by
                        offering a seamless platform where opportunities and talent connect.</p>
                    <p><i class="fa fa-check text-primary me-3"></i>Job application assistance</p>
                    <p><i class="fa fa-check text-primary me-3"></i>Candidate search assitance</p>
                    <p><i class="fa fa-check text-primary me-3"></i>AI powered cover letters </p>
                    <a class="btn btn-primary py-3 px-5 mt-3" href="/site/about">Read More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Testimonial Start -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <h1 class="text-center mb-5">Our Clients Say!!!</h1>
            <div class="owl-carousel testimonial-carousel">
                <div class="testimonial-item bg-light rounded p-4">
                    <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                    <p>I had been job hunting for months without much luck, but once I found Kazi Smart and their 'Apply
                        for Me' service, everything changed. They applied to positions that matched my skills and
                        interests, and within a few weeks, I had multiple interviews lined up. I recently landed a great
                        marketing role, and I couldn’t be more grateful!</p>
                    <div class="d-flex align-items-center">

                        <a href="https://www.flaticon.com/free-icons/afro" title="afro icons"><img
                                    class="img-fluid flex-shrink-0 rounded" src="/img/testimonial-3.png"
                                    style="width: 50px; height: 50px;"></a>
                        <div class="ps-3">
                            <h5 class="mb-1">Dennis Munyao</h5>
                            <small>Marketing Professional</small>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item bg-light rounded p-4">
                    <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                    <p>As a software developer, I was overwhelmed by the number of job postings out there, but Kazi
                        Smart made the process so much easier. Their service took the stress out of applying, and they
                        made sure my applications were tailored to the roles I wanted. I ended up getting hired for a
                        position that’s the perfect fit!<br/><br/></p>

                    <div class="d-flex align-items-center">
                        <a
                                    href="https://www.flaticon.com/free-icons/woman" title="woman icons"><img
                                        src="/img/testimonial-1.png" style="width:50px; height:50px"></a>
                        <div class="ps-3">
                            <h5 class="mb-1">Grace Wanjiru</h5>
                            <small>Software Developer</small>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item bg-light rounded p-4">
                    <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                    <p>We were struggling to find candidates with the right combination of skills and experience until
                        we tried Kazi Smart's Candidate Match service. Their curated list of candidates saved us time
                        and delivered exactly what we were looking for. We've hired two fantastic team members through
                        this service, and we’ll definitely be using it again</p>
                    <div class="d-flex align-items-center">
                        <a href="https://www.flaticon.com/free-icons/black-man" title="black man icons">
                            <img class="img-fluid flex-shrink-0 rounded" src="/img/testimonial-4.png"
                                 style="width: 50px; height: 50px;">
                        </a>
                        <div class="ps-3">
                            <h5 class="mb-1">Peter Otieno</h5>
                            <small>HR Manager</small>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item bg-light rounded p-4">
                    <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                    <p>The Candidate Match service from Kazi Smart is a game-changer. We received a targeted list of
                        highly qualified candidates who fit our specific needs. The process was smooth, and it took a
                        lot of the legwork out of hiring for our busy team. I highly recommend it to any company looking
                        for top talent!<br/><br/></p>
                    <div class="d-flex align-items-center">
                        <a href="https://www.flaticon.com/free-icons/teacher" title="woman icons"><img height="80"
                                                                                                       src="/img/testimonial-2.png" style="width:50px; height:50px"></a>
                        <br/>
                        <div class="ps-3">
                            <h5 class="mb-1">Linda Njeri</h5>
                            <small>Talent Acquisition Lead</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->
</div>