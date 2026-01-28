<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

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
        "epasts" => "antra@antra.lv",
        "valodas" => ["HTML", "Javascript", "SQL"]
    ]
];


echo "<ul>\n";

foreach ($personas as $person) {
    echo "  <li>\n";
    echo "    <h1>{$person['vards']}</h1>\n";
    echo "    <p>{$person['vecums']}</p>\n";
    echo "    <p>{$person['epasts']}</p>\n";


    echo "    <ul>\n";
    foreach ($person['valodas'] as $valoda) {
        echo "      <li>$valoda</li>\n";
    }
    echo "    </ul>\n";

    echo "  </li>\n";
}

echo "</ul>\n";
?>





</body>
</html>
