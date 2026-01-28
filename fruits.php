<?php

$students = [
    [
        "Vārds" => "Džons",
        "Vecums" => 20,
        "Atzīmes" => [90, 85, 88]
    ],
    [
        "Vārds" => "Džena",
        "Vecums" => 22,
        "Atzīmes" => [92, 80, 84]
    ],
    [
        "Vārds" => "Džo",
        "Vecums" => 21,
        "Atzīmes" => [78, 85, 90]
    ]
];

foreach ($students as $value) {
    echo $value["Vārds"] . "\n";
}






// $fruits = array("Ābols", "Banāns", "Ķirsies", "Dateles");
//    echo $fruits[1]

//    $ages = array("Alise" => 30, "Bobs" => 25, "Čārlijs" => 35);
//    echo $ages["Bobs"];