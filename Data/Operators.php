<?php
class Operators
{
    var string $name;

    var string $title;

    public function __construct(string $name = "", string $title = "Dr"){
        $this->name = $name;
        $this->title = $title;
    }

    function sayHello(string $name): void
    {
        echo "Hi $name, my codename is $this->name" . PHP_EOL;
    }
}

class EliteOperators extends Operators
{
    public function __construct(string $name = "")
    {
        //tidak wajib, tapi direkomendasikan
        parent::__construct($name, "Elite");
    }

    function sayHello(string $name): void
    {
        echo "Hi $name, my e.codename is $this->name" . PHP_EOL;
    }
}