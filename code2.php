<?php

$colors = ['red', 'blue', 'green', 'yellow'];
$result = "Colors: ";

for ($i = 0; $i < count($colors); $i++) {
    $result .= $colors[$i];

    if ($i < count($colors) - 1) {
        $result .= ", ";
    }
}

echo $result;
