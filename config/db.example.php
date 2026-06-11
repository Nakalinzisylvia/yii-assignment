<?php
// Copy this file to config/db.php and fill in your credentials.
return [
    'class'    => 'yii\db\Connection',
    'dsn'      => 'pgsql:host=localhost;port=5432;dbname=yii2_assignment',
    'username' => 'postgres',
    'password' => 'YOUR_PASSWORD_HERE',
    'charset'  => 'utf8',
    'schemaMap' => [
        'pgsql' => 'yii\db\pgsql\Schema',
    ],
];
