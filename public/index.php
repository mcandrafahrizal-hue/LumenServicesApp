<?php

session_start(); // menyimpan token login di sisi client

$app = require __DIR__.'/../bootstrap/app.php';
$app->run();
