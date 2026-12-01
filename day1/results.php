<?php

$input = json_decode(file_get_contents(__DIR__ . '/input.json'), true);

$idRepetitions = array_count_values($input);

arsort($idRepetitions);

$mostFrequent = array_slice(array_keys($idRepetitions), 0, 3);
$mostFrequentResult = array_product($mostFrequent);

$leastFrequent = array_slice(array_keys($idRepetitions), count($idRepetitions) - 3, 3);
$leastFrequentResult = array_product($leastFrequent);

echo "PART 1 RESULT: 3 most common IDs multiplied together: " . $mostFrequentResult . "\n";

echo "PART 2 RESULT: 3 least common IDs multiplied together: " . $leastFrequentResult . "\n";
