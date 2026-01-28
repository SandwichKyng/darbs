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



   foreach($personas as $person){
         echo $person["vards"] . " ";

         foreach($person["valodas"] as $valoda){
               echo $valoda .  " " ;
         }
   }




    // echo $personas[0]["vards"];
