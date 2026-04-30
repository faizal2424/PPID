<?php
require 'vendor/autoload.php';
require 'vendor/yiisoft/yii2/Yii.php';
$config = require 'config/console.php';
$app = new yii\console\Application($config);
try {
    $app->db->open();
    echo "DB Connection OK\n";
    $user = \Da\User\Model\User::findOne(1);
    echo "User 1: " . ($user ? $user->username : "Not found") . "\n";
} catch (\Exception $e) {
    echo "DB Error: " . $e->getMessage() . "\n";
}
