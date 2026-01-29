<?php

namespace Data;

require_once "Animal.php";

interface AnimalShelter
{
    function adopt(string $name): Animal;
}

class CatShelter implements AnimalShelter
{
    public function adopt(string $name): Cat
    {
        $cat = new Cat();
        $cat->name = $name;
        return $cat;
    }
}


class BunnyShelter implements AnimalShelter
{
    public function adopt(string $name): Bunny
    {
        $dog = new Bunny();
        $dog->name = $name;
        return $dog;
    }
}