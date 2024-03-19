<?php
/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Main application asset bundle.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class ArgonAsset extends AssetBundle
{
    public $basePath = '@webroot/argon';
    public $baseUrl = '@web/argon';
    public $css = [
        'assets/css/nucleo-icons.css',
        'assets/css/nucleo-svg.css',
        'assets/css/argon-dashboard.css'
    ];
    public $js = [
        'assets/js/core/popper.min.js',
        'assets/js/argon-dashboard.min.js',
        'lib/waypoints/waypoints.min.js',
        'lib/owlcarousel/owl.carousel.min.js',
        'js/main.js'

    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
        FontsAsset::class
    ];
}
