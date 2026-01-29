<?php

require_once "Data/Food.php";
require_once "Data/AnimalShelter.php";
require_once "Data/Animal.php";

$catShelter = new \Data\CatShelter();
$cat = $catShelter->adopt("Rosmontis");
$cat->eat(new \Data\AnimalFood());

$bunnyShelter = new \Data\BunnyShelter();
$bunny = $bunnyShelter->adopt("Kroos");
$bunny->eat(new \Data\Food());