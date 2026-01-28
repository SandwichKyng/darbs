<?php

$assocAnimal = [
    "nosaukums" => "Lauva",
    "masa" => 250,
    "klase" => "zīdītājs",
    "laupījums" => ["gazele", "zebra"]
];

$animals = [
    $assocAnimal,
    [
        "nosaukums" => "Vilks",
        "masa" => 50,
        "klase" => "zīdītājs",
        "laupījums" => ["stirna", "zaķis"]
    ],
    [
        "nosaukums" => "Ērglis",
        "masa" => 6,
        "klase" => "putns",
        "laupījums" => ["pele", "zivs"]
    ]
];

foreach ($animals as $animal) {
    var_dump($animal);
    echo "\n";
}
