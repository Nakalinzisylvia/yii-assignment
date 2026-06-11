<?php

$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'yii2-assignment',
    'name' => 'Yii2 Assignment',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => 'your-secret-key-change-me',
            'enableCsrfValidation' => true,
        ],
        'components' => [
    'assetManager' => [
        'basePath' => '@webroot/assets',
        'baseUrl' => '@web/assets',
    ],
],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'shorten'           => 'url-shortener/shorten',
                'expand'            => 'url-shortener/expand',
                '<code:[a-zA-Z0-9]+>' => 'url-shortener/redirect',
                'queue'             => 'queue/index',
                'queue/add'         => 'queue/add',
                'queue/fetch'       => 'queue/fetch',
                'queue/complete/<id:\d+>' => 'queue/complete',
                ''                  => 'site/index',
                '<controller>/<action>' => '<controller>/<action>',
            ],
        ],
    ],
    'params' => [
        'adminEmail' => 'admin@example.com',
    ],
];

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = ['class' => 'yii\debug\Module'];
    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = ['class' => 'yii\gii\Module'];
}

return $config;
