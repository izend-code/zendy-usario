<?php

defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'test');

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/vendor/yiisoft/yii2/Yii.php';

// GeneratePasswordTest reads the configuration of the user module
new \yii\console\Application([
    'id' => 'zendy-usario-tests',
    'basePath' => __DIR__,
    'vendorPath' => dirname(__DIR__) . '/vendor',
    'modules' => ['user' => ['class' => \Da\User\Module::class]],
]);
