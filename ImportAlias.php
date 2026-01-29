<?php

require_once "Data/Conflict.php";
require_once "Data/Helper.php";

use Data\one\Conflict as Conflict1;
use Data\two\Conflict as Conflict2;
use function Helper\helpMe as help;
use const Helper\APPLICATION as APP;

$conflict1 = new Conflict1();
$conflict1 = new Conflict2();

help();

echo APP . PHP_EOL;