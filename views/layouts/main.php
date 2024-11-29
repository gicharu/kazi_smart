<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\assets\FontsAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);
FontsAsset::register($this);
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

<body>
    <div class="container-xxl bg-white p-0">
        <?php $this->beginBody() ?>
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->
            <?php
            NavBar::begin([
                'brandLabel' => '<h3 class="m-0 text-primary">' . Yii::$app->name . '</h3>',
                'brandUrl' => Yii::$app->homeUrl,
                'options' => [
                    'class' => 'navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0',
                ]
            ]);
            echo Nav::widget([
                'options' => ['class' => 'navbar-nav ms-auto p-4 p-lg-0'],
                'encodeLabels' => false,
                'items' => [
                    ['label' => 'Home', 'url' => ['/site/index']],
                    ['label' => 'About', 'url' => ['/site/about']],
                    ['label' => 'Jobs', 'url' => ['/jobs/index']],
                    ['label' => 'Dashboard', 'url' => ['/dashboard/index'], 'visible' => !Yii::$app->user->isGuest],
                    ['label' => 'Contact', 'url' => ['/site/contact']],
                    Yii::$app->user->isGuest
                        ? ['label' => 'Login <i class="fa fa-arrow-right ms-3"></i>', 'url' => ['/site/login'], 'linkOptions' => [
                            'class' => 'btn btn-primary rounded-0 py-4 px-lg-5 d-none d-lg-block',
                        ]]
                        : '<li class="nav-item">'
                        . Html::beginForm(['/site/logout'])
                        . Html::submitButton(
                            'Logout (' . Yii::$app->user->identity->first_name . ')',
                            ['class' => 'nav-link btn btn-link logout']
                        )
                        . Html::endForm()
                        . '</li>'
                ]
            ]);
            NavBar::end();
            ?>

<!--        <main id="main" class="flex-shrink-0" role="main">-->
<!--            <div class="container-fluid p-0">-->
                <?php if (!empty($this->params['breadcrumbs'])) : ?>
                    <!-- <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?> -->
                <?php endif ?>
                <?= Alert::widget() ?>
                <?= $content ?>
<!--            </div>-->
<!--        </main>-->




        <!-- Back to Top -->
<!--        <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn">-->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
        <footer id="footer" class="mt-auto py-3 bg-light">
            <div class="container">
                <div class="row text-muted">
                    <div class="col-md-6 text-center text-md-start">&copy; <?= Yii::$app->name . ' ' . date('Y') ?></div>
                    <div class="col-md-6 text-center text-md-end">Powered By Mnemonics Systems</div>
                </div>
            </div>
        </footer>

        <?php $this->endBody() ?>
    </div>
</body>

</html>
<?php $this->endPage() ?>