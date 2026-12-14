<?php
require __DIR__ . "/../vendor/autoload.php";
require __DIR__ . "/../config/config.php";
Flight::set("pdo", $pdo);
require __DIR__ . "/../config/routes.php";
Flight::start();
