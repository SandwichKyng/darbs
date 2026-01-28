<?php
$personas = [
    [
        "vards" => "Jānis",
        "vecums" => 20,
        "epasts" => "janis@janis.lv",
        "valodas" => ["PHP", "Python", "Java"]
    ],
    [
        "vards" => "Antra",
        "vecums" => 34,
        "epasts" => "antra@antra.com",
        "valodas" => ["HTML", "Javascript", "SQL"]
    ]
];

    echo $personas[0]["vards"];

   foreach($personas as $person){
         echo $person["vards"] . " ";
   }

?>
