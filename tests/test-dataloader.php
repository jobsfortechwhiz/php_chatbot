<?php

require_once "../core/bootstrap.php";

echo "<pre>";

print_r(DataLoader::semanticGroups());

echo "<hr>";

print_r(DataLoader::technologies());

echo "<hr>";

print_r(DataLoader::intents());