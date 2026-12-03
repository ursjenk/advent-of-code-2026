<?php

$input = file_get_contents(__DIR__ . '/input.txt');
$part1SquareCount = 0;
$inputLines = explode("\n", $input);

foreach ($inputLines as $line) {
    $inputMapped[] = str_split($line);
}

foreach ($inputMapped as $rowIndex => $rowData) {
    $treePositions = array_keys($rowData, '#');

    if (count($treePositions) >= 2) {
        $count = count($treePositions);

        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) { 
                $distance = $treePositions[$j] - $treePositions[$i];
                $potentialSquareRowIndex = $rowIndex + $distance;
                
                if (isset($inputMapped[$potentialSquareRowIndex])) {   
                    $potentialSquareRow = $inputMapped[$potentialSquareRowIndex];
                    
                    if ($potentialSquareRow[$treePositions[$i]] === '#' && $potentialSquareRow[$treePositions[$j]] === '#') {
                        $part1SquareCount++;
                    }
                }
            }
        }

    }
}

echo "PART 1 RESULT: Total number of squares formed by trees: " . $part1SquareCount . "\n";

