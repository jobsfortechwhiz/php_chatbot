<?php

require_once "../core/bootstrap.php";

echo "<pre>";

$result = AIClient::ask(

"Explain Java in one paragraph."

);

print_r($result);