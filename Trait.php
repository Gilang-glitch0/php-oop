<?php

require_once "Data/SayGoodbye.php";

use Data\Traits\{Person, SayHello, SayGoodbye};

$person = new Person();
$person->goodBye("Taunt");
$person->hello("Harken");

$person->name = "Adrenaline";
var_dump($person);

$person->run();