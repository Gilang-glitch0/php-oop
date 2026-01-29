<?php

require_once "Data\Programmer.php";

$company = new Company();
$company->programmer = new Programmer("Dark");
var_dump($company);

$company->programmer = new BackendProgrammer("Dark");
var_dump($company);

$company->programmer = new FrontendProgrammer("Dark");
var_dump($company);

sayHelloProgrammer(new Programmer("Dark"));
sayHelloProgrammer(new BackendProgrammer("Dark"));
sayHelloProgrammer(new FrontendProgrammer("Dark"));