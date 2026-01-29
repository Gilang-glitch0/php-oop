<?php
require_once "Data\Operators.php";

$operators = new Operators();
$operators->name = "Amiya";
$operators->sayHello("Night");

$eoperators = new EliteOperators();
$eoperators->name = "Blaze";
$eoperators->sayHello("Night");
