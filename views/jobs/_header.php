<?php
use yii\bootstrap5\Breadcrumbs;

/**
 * @var yii\web\View $this
 */
?>
<div class="container-xxl py-5 bg-dark page-header mb-5">
   <div class="container my-5 pt-5 pb-4">
      <h1 class="display-3 text-white mb-3 animated slideInDown">
         <?= $this->title ?>
      </h1>
      <?php
      if(Yii::$app->user->isGuest) {
          echo Breadcrumbs::widget([
              'activeItemTemplate' => "<li class=\"active text-white text-uppercase \">&nbsp; / {link}</li>\n",
              'homeLink' => [
                  'label' => Yii::t('yii', 'Home'),
                  'url' => Yii::$app->homeUrl,
              ],
              'links' => isset ($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
          ]);
      }
         ?>
   </div>
   <!-- Header End -->
   <!-- <div class="container-xxl py-5 bg-dark page-header mb-5">
        <div class="container my-5 pt-5 pb-4">
            <h1 class="display-3 text-white mb-3 animated slideInDown"><?= $this->title ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb text-uppercase">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Job Detail</li>
                </ol>
            </nav>
        </div> -->
</div>
<!-- Header End -->