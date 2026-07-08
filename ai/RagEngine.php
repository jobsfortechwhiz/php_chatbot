<?php

class RagEngine{

    public static function buildPrompt($question){

        /*
         * Parse query
         */

        $query = QueryParser::parse($question);

        /*
         * Detect reasoning
         */

        $reasoning = Reasoning::detect($question);

        /*
         * Search database
         */

       $searchResult = SearchEngine::search($question);

$optimized = ContextOptimizer::build(
    $question,
    $searchResult
);

$context = $optimized["context"];

$prompt = PromptBuilder::build(
    $question,
    $context
);

return $prompt;

    }

}