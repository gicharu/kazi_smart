<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'About';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card mb-4">
    <div class="card-header pb-0">
        <h6>
            <?= Html::encode($this->title) ?>
        </h6>
    </div>
    <div class="card-body">
        <p>
            This is the About page. You may modify the following file to customize its content:
        </p>

        <code><?= __FILE__ ?></code>
    </div>
</div>