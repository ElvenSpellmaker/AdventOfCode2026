<?php

$move = 0;
$pos = 0;

$string = 'roygbv';
$modulo = strlen($string);
$string = $string . $string;

$programme = str_split(rtrim(file_get_contents(__DIR__ . '/d2.txt')));

foreach ($programme as $next)
{
	$newPos = strpos($string, $next, $pos + 1);
	$pos = $newPos % $modulo;
	$move += ($newPos - $pos);
}

echo $move, "\n";
