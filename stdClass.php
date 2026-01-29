<?php

use Data\Traits\Person;

$array = [
    "firstName" => "Oblivion",
    "middleName" => "The Forgotten",
    "lastName" => "Memory"
];

$object = (object) $array;

var_dump($object);

echo "First Name $object->firstName" . PHP_EOL;
echo "Middle Name $object->middleName" . PHP_EOL;
echo "Last Name $object->lastName" . PHP_EOL;

$arraylagi = (array) $object;
var_dump($arraylagi);

require_once "Data/Civilian.php";

$civilian = new Civilian("Cesus", "Teapots Of Utopia");
var_dump($civilian);

$arrayCivilian = (array) $civilian;
var_dump($arrayCivilian);