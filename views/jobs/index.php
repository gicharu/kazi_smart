<?php

use yii\helpers\Html;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var app\models\search\JobsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Jobs';
$this->params['breadcrumbs'][] = $this->title;
?>
<?= $this->render('_header'); ?>
<div class="container-xxl py-5">
    <div class="container">

        <!-- Search Start -->
        <?php
        echo $this->render('/jobs/_search', [
            'model' => $searchModel
        ]);
        ?>
        <!-- Search End -->

        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemOptions' => ['class' => 'custom-row-class'], // You can add custom options to each item
            'layout' => "{items}\n{pager}", // Customize the layout as needed 
            'itemView' => '_list_jobs',
            'pager' => [
                'linkContainerOptions' => [
                    'class' => 'page-item',
                ],
                'linkOptions' => [
                    'class' => 'page-link'
                ],
                'disabledPageCssClass' => 'page-link',
            ],
        ]);

        ?>


    </div>
</div>