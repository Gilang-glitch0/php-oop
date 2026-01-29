<?php
namespace{ //global namespace

require_once "Data/Conflict.php";
require_once "Data/Helper.php";

$conflict1 = new Data\one\Conflict();
$conflict2 = new Data\two\Conflict();

echo Helper\APPLICATION . PHP_EOL;

Helper\helpMe();

}