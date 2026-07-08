<?php

require_once "../core/bootstrap.php";

$question="Compare Java and Kotlin";

$content="

Java is object oriented.

Kotlin is officially supported for Android.

Both run on JVM.

";

echo "<pre>";

echo PromptBuilder::build(

   "SUMMARY",

    $question,

    $content

);