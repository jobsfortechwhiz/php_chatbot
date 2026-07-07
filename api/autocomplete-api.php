<?php

header("Content-Type: application/json");

require_once "../core/bootstrap.php";

$text=$_GET["q"] ?? "";

echo json_encode(

    AutoComplete::suggest($text)

);