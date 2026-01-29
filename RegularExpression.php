<?php

$matches = [];
$result = preg_match_all("/vio|the|syn/i", "Violet The V-Synth", $matches);

var_dump($result);
var_dump($matches);

$result = preg_replace("/anj!ng|b4ngs4t/i", "***", "dasar lu anj!ng dan b4ngs4t!");

var_dump($result);

$result = preg_split("/[\s,-]/", "Dante The TimeKeeper,From,T.Corp");

var_dump($result);