<?php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);
require_once "../core/bootstrap.php";

$q = "Explain Java Collections";

$query = QueryParser::parse($q);

$result = SearchEngine::search($query);

//$articles = SearchEngine::search($q);

//$result = ContextOptimizer::build($q, $articles);

echo "<pre>";

print_r($result);