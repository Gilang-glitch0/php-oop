<?php

require_once "Data/Conflict.php";
require_once "Data/Helper.php";

use Data\one\Conflict;
use function Helper\helpMe;
use const Helper\APPLICATION;

$conflict1 = new Conflict();
$conflict1 = new Data\two\Conflict();

helpMe();

echo APPLICATION . PHP_EOL;