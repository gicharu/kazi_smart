<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\assets\ArgonAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;

ArgonAsset::register($this);
AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>

<body class="g-sidenav-show bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
    <aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
        <div class="sidenav-header">
            <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
            <a class="navbar-brand m-0" href="<?= Url::to(['/dashboard/index']); ?>">
                <!-- <img src="/argon/assets/img/logo-ct-dark.png" class="navbar-brand-img h-100" alt="main_logo"> -->
                <h3>KAZI SMART</h3>
            </a>
        </div>
        <hr class="horizontal dark mt-0">
        <div class="collapse navbar-collapse ps--active-y ps w-auto">
            <?=
            Nav::widget([
                'options' => ['class' => 'navbar-nav'],
                'encodeLabels' => false,
                'items' => [
                    ['label' => '<div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
            </div><span class="nav-link-text ms-1">Dashboard</span>', 'url' => ['/dasboard/index']],
                    ['label' => '<div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fas fa-user-check text-primary text-sm opacity-10"></i>
                </div><span class="nav-link-text ms-1">My Jobs</span>', 'url' => ['/site/about']],
                    ['label' => '<div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fas fa-user-tie text-primary text-sm opacity-10"></i>
                </div><span class="nav-link-text ms-1">Find Jobs</span>', 'url' => ['/jobs/index']],
                    [
                        'label' => '<div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fas fa-id-card text-primary text-sm opacity-10"></i>
                </div><span class="nav-link-text ms-1">Profile</span>',
                        'url' => ['profile/index']
                    ],
                    '<li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Settings</h6>
                    </li>',
                    [
                        'label' => '<div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="fas fa-user-cog text-primary text-sm opacity-10"></i>
                </div><span class="nav-link-text ms-1">Account</span>',
                        'url' => ['settings/index']
                    ],
                    '<li class="nav-item mt-3">
                    <hr class="horizontal dark mt-0">
                    </li>',
                    [
                        'label' => '<div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-sign-out-alt text-primary text-sm opacity-10"></i>
            </div><span class="nav-link-text ms-1">Logout</span>',
                        'url' => ['/dashboard/logout'],
                        'linkOptions' => [
                            'data' => [
                                'method' => 'post'
                            ]
                        ]
                    ],

                ]
            ]);
            ?>
        </div>
        <!-- <div class="collapse navbar-collapse ps--active-y ps w-auto " id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" href="../pages/dashboard.html">

                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="../pages/tables.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-calendar-grid-58 text-warning text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Tables</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="../pages/billing.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-credit-card text-success text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Billing</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="../pages/virtual-reality.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-app text-info text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Virtual Reality</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="../pages/rtl.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-world-2 text-danger text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">RTL</span>
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Account pages</h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="../pages/profile.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Profile</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="../pages/sign-in.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-single-copy-04 text-warning text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Sign In</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="../pages/sign-up.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-collection text-info text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Sign Up</span>
                    </a>
                </li>
            </ul>
        </div> -->
    </aside>
    <?php $this->beginBody() ?>



    <main id="main" class="main-content position-relative border-radius-lg" role="main">
        <?php
        NavBar::begin([
            // 'brandLabel' => '<h3 class="m-0 text-primary">' . Yii::$app->name . '</h3>',
            // 'brandUrl' => Yii::$app->homeUrl,
            'options' => [
                'class' => 'navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl',
            ]
        ]);

        echo Breadcrumbs::widget([
            'tag' => "ol",
            'options' => [
                'class' => 'breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5'
            ],
            'activeItemTemplate' => '<li class="breadcrumb-item text-sm text-white active" aria-current="page">{link}</li>',
            'itemTemplate' => "<li class=\"breadcrumb-item text-sm text-white\">{link}</li>\n", // template for all links
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],

        ]);
        // echo '<h6 class="font-weight-bolder text-white mb-0">' . $this->title . '</h6>';
        // echo '</nav>';
        echo '<div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">';
        echo '<div class="ms-md-auto pe-md-3 d-flex align-items-center"></div>';
        echo Nav::widget([
            'options' => ['class' => 'navbar-nav  justify-content-end'],
            'encodeLabels' => false,
            'items' => [
                [
                    'label' => '<i class="fa fa-user me-sm-1"></i>
            <span class="d-sm-inline d-none">John Doe</span>',
                    'url' => ['/profile/index'],
                    'linkOptions' => [
                        'class' => 'text-white'
                    ]
                ],
            ]
        ]);
        NavBar::end();
        echo '</div>'
        ?>

        <div class="container-fluid py-4">
            <?= Alert::widget() ?>
            <div class="row">
                <div class="col-12">
                    <?= $content ?>

                </div>
            </div>
        </div>
    </main>




    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    <footer id="footer" class="mt-auto py-3 bg-light">
        <div class="container">
            <div class="row text-muted">
                <div class="col-md-6 text-center text-md-start">&copy;<?= Yii::$app->name . ' ' . date('Y') ?></div>
                <div class="col-md-6 text-center text-md-end"><?= Yii::powered() ?></div>
            </div>
        </div>
    </footer>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>