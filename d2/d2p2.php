<?php

$curr = 'r';
$pos = 0;
$move = 0;

$string = 'roygbv';
$prefer = $string[0] . strrev(substr($string, 1));
$modulo = strlen($string);

$programme = str_split(rtrim(file_get_contents(__DIR__ . '/d2.txt')));

$counts = array_count_values($programme);

while (count($counts))
{
	for (; $pos < $modulo && ! array_key_exists($prefer[$pos], $counts); $pos++);
	$next = $prefer[$pos];

	$currentPosition = strpos($string, $curr);
	$nextPosition = strpos($string, $next);
	$distance = ($nextPosition - $currentPosition + $modulo) % $modulo;

	if ($distance === 0)
	{
		$distance = $modulo;
	}

	$move += $distance + ($counts[$next] - 1) * $modulo;
	$curr = $next;
	unset($counts[$next]);
	$pos++;
}

echo $move, "\n";
