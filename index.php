<?php
require 'vendor/autoload.php';
use App\models\user;

$u=new user();
$u->hello();
$logger = new \App\Logger();
echo "created";
