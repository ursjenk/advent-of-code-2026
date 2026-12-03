<?php

$input = "yyyyrooroogoyorgvgggvryrrrgoggrrgrrgvrgryrgyryvgyoyyvvooggoryyvvgggvyyyyyrgvroyorrrggrrryrggrygrrorgrggrgrvgrvyvogyrrvvoyrorgyrryrooroogyvrvogvrvryvyvroroorggoyoyoygrvyvrvgyggoggrgyoggyooyryvvygyovorrryvyygyvggrggrrgyggvvrrrgrgyyrogyvovgrrrrggrggoyyrgryrrgrrryyygvrgvvovovyyovrgyoyrrvrgrvrrrrrrorgyrvvrggryrryvgvrgyrvgrvoyovyvgrorrygrrvrovgyrvorovvggyrgovyryvryyyyrrgovrygovvgorvgoryrrygooygvgyrgyvgryyovrryyrvooogrrgygogyrvyvrrgrvrgvrrgrgryyyyroyrvvvorggovyyyrorrvgygggrvryyyoyrggrrrvrgvroyggrrgvororyryooroygyroovyyrvyvyyrrgvvggoyrooyogoyyoyrryrorrrgrgvgvgyogvgorvrvyrgooyyoyyrgyyygrvryrrvgvrrggyvrrvrvgoyyyvgoyvoyryyovrryyyovvvygoggvoygyoovoyoyyovrgrrvrgggrygggvyvvygvgrgvgroygyoyyrrorrroroyoygvvgrrgoyyryvvgyvrovgrogyvryrovovvyorgygvyrvvgryygyygoygryroryyrgovyvvvgroggrygyryyyyygygyyvyorgryyrvggrorgyvoggyrgrrrggyovgvvgyyyyogyroygygvryyrygyrovrryooovygvgryrgrroyyrggvggrgrgvgryroyvgoyvrgyroyygyggrryygrorygrgyorvgoogyyvgggrvrrrrrvvygvryyrryggryogyyrygygyvoyvvvvoggoggryryyrvyrygrorrryyrrrogggyyogyrgvyyryyvryryrryyvgrgvvovorrrgyrgygrvygryyrorvgoryrovyrgryrooorrygvgyggr";
$sequence = ["r", "o", "y", "g", "b", "v"];

$sequenceLength = count($sequence);

function getTotalDistance($data, $sequence, $sequenceLength, $prevPosition = 0, $prevColor = null) {
    $total = 0;

    foreach (str_split($data) as $color) {

        $position = array_search($color, $sequence);

        if ($position > $prevPosition) {
            $total += $position - $prevPosition;
        } else {
            $total += $sequenceLength - $prevPosition + $position;
        }

        $prevPosition = $position;
        $prevColor = $color;
    }

    return $total;
}

$totalPart1 = getTotalDistance($input, $sequence, $sequenceLength, 0, $sequence[0]);

echo "PART 1 RESULT: Total distance traveled: " . $totalPart1 . "\n";

$totalPart2 = 0;
$inputPart2 = str_split($input);
$sequencePart2 = array_reverse($sequence);

unset($sequencePart2[array_search($sequence[0], $sequencePart2)]);
array_unshift($sequencePart2, $sequence[0]);

usort($inputPart2, function ($a, $b) use ($sequencePart2) {
    $pos_a = array_search($a, $sequencePart2);
    $pos_b = array_search($b, $sequencePart2);
    return $pos_a - $pos_b;
});


$totalPart2 = getTotalDistance(implode($inputPart2), $sequence, $sequenceLength, 0, $sequence[0]);

echo "PART 2 RESULT: Total distance traveled: " . $totalPart2 . "\n";

