<?php

$numbers = array_count_values(explode("\n", rtrim(file_get_contents(__DIR__ . '/d1.txt'))));
arsort($numbers);

echo array_product(array_slice(array_keys($numbers), 0, 3)), "\n";
