<?php

require_once "Exception/ValidationException.php";
require_once "Data/LoginRequest.php";
require_once "Helper/ValidationUtil.php";

$request = new LoginRequest();
$request->username = "Night";
$request->password = "rahasia";

// ValidationUtil::validate($request)

ValidationUtil::validate($request);

class RegisterUserRequest {
    public ?string $name;
    public ?string $address;
    public ?string $email;
}

$register = new RegisterUserRequest();
$register->name = "Night";
$register->address = "D Site";
$register->email = "night@gmail.com";

ValidationUtil::validateReflection($register);