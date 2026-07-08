<?php

class PromptBuilder{

    public static function build(

        $reasoning,

        $question,

        $content,

        $memory = ""

    ){

        $reasoning = strtoupper($reasoning);

        $file = strtolower($reasoning).".txt";

        $path = dirname(__DIR__)."/prompts/".$file;

        if(!file_exists($path)){

            $path = dirname(__DIR__)."/prompts/search.txt";

        }

        $template = file_get_contents($path);

        $template = str_replace(

            "{QUESTION}",

            $question,

            $template

        );

        $template = str_replace(

            "{CONTENT}",

            $content,

            $template

        );

        $template = str_replace(

            "{MEMORY}",

            $memory,

            $template

        );

        return $template;

    }

}