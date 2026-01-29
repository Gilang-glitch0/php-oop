<?php

require_once "Helper/MathHelper.php";

use Helper\MathHelper;

echo MathHelper::$name . PHP_EOL;

MathHelper::$name = "Blingsuer";
echo MathHelper::$name . PHP_EOL;

$result = MathHelper::sum(100, 100, 100, 100, 100);
echo "Result : $result" . PHP_EOL;