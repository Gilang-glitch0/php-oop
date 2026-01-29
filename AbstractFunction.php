<?php

require_once "Data/Animal.php";

use Data\{Animal, Cat, Bunny};

$cat = new Cat();
$cat->name = "Evil Larry";
$cat->run();

$bunny = new Bunny();
$bunny->name = "Blossom";
$bunny->run();