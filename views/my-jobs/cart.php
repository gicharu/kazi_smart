<?php

$this->title = 'My Cart';
$this->params['breadcrumbs'][] = ['label' => 'Jobs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card mb-4">
    <div class="card-header pb-0">
        <h6>Selected Jobs</h6>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <?php
        echo \yii2mod\cart\widgets\CartGrid::widget([
            // Some widget property maybe need to change.
            'gridOptions' => [
                'showFooter' => true,
                'layout' => "{items}\n{summary}\n{pager}",
                'options' => [
                    'class' => 'table-responsive p-0'
                ],
                'tableOptions' => ['class' => 'table align-items-center mb-0'],
                'summary' => 'MPESA'
            ],

            'cartColumns' => [
                [
                    'class' => 'yii\grid\SerialColumn',
                    'headerOptions' => [
                        'class' => 'text-uppercase text-secondary text-xxs font-weight-bolder opacity-7'
                    ],
                    // you may configure additional properties here
                ],
                [
                    'attribute' => 'label',
                    'format' => 'raw',
                    'label' => 'Job',

                    'content' => function ($model, $key, $index, $column) {

                        return \yii\bootstrap5\Html::a($model->label, [
                            'my-jobs/view', 'id' => $model->job_id
                        ]);
                    },
                    'headerOptions' => [
                        'class' => 'text-uppercase text-secondary text-xxs font-weight-bolder opacity-7'
                    ],
//                    'contentOptions' => [
//                            'class' => 'd-flex px-2 py-1'
//                    ],
                    'footer' => '<b>Total cost</b>',
                ],
                [
                    'attribute' => 'price',
                    'headerOptions' => [
                        'class' => 'text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2'
                    ],
                    'footer' => Yii::$app->cart->getAttributeTotal('price')
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} &nbsp; {delete}',
                    'headerOptions' => [
                        'class' => 'text-uppercase text-secondary text-xxs font-weight-bolder opacity-7'
                    ],
                    'urlCreator' => function ($action, $model, $key, $index) {

                        if ($action === 'delete') {
                            Yii::debug($model->attributes, __METHOD__);
                            return \yii\helpers\Url::to(['my-jobs/delete', 'id' => $model->job_id]);

                        }
                        if ($action === 'view') {
                            Yii::debug($model->attributes, __METHOD__);
                            return \yii\helpers\Url::to(['my-jobs/view', 'id' => $model->job_id]);

                        }
                    }
//                    'buttons' => [
//                        'download' => function ($url) {
//                            return Html::a(
//                                '<span class="glyphicon glyphicon-arrow-down"></span>',
//                                $url,
//                                [
//                                    'title' => 'Download',
//                                    'data-pjax' => '0',
//                                ]
//                            );
//                        },
//                    ],
                ],
            ]

        ]);
        ?>
    </div>
</div>
