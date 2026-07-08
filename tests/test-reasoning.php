<?php

require_once "../core/bootstrap.php";

$tests=[

"Explain Java",

"Compare Java vs Kotlin",

"DevOps roadmap",

"Java interview questions",

"Generate docker quiz",

"Buy Java PDF",

"Need contact details",

"Android projects",

"Teach me Spring Boot"

];

echo "<pre>";

foreach($tests as $q){

    echo $q;

    echo "\n";

    echo Reasoning::detect($q);

    echo "\n-----------------------\n";

}