<?php

require_once "../core/bootstrap.php";

echo "<pre>";

$response = AIClient::ask(

"Say Hello"

);

print_r($response);