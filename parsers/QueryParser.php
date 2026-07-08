<?php

require_once __DIR__ . "/synonyms.php";
require_once __DIR__ . "/stopwords.php";

class QueryParser{

    public static function parse($question){

        $question = strtolower(trim($question));

        // Normalize synonyms first
        $question = Synonyms::normalize($question);

        $strict = false;

        $exclude = [];

        /*
         * Detect ONLY
         */

        if(
            preg_match(
                '/\bonly\b/i',
                $question
            )
        ){

            $strict = true;

            $question = preg_replace(
                '/\bonly\b/i',
                '',
                $question
            );

        }

        /*
         * Detect negative keywords
         */

        if(

            preg_match(

                '/\b(?:except|without|exclude|excluding|not)\b(.*)$/i',

                $question,

                $match

            )

        ){

            $excludePart = trim($match[1]);

            $exclude = preg_split(

                '/\s+/',

                StopWords::remove($excludePart)

            );

            $question = preg_replace(

                '/\b(?:except|without|exclude|excluding|not)\b.*$/i',

                '',

                $question

            );

        }

        /*
         * Remove stop words
         */

        $question = StopWords::remove($question);

        /*
         * Build keyword list
         */

        $keywords = preg_split(

            '/\s+/',

            trim($question)

        );

        $keywords = Fuzzy::correct($keywords);
        $keywords = array_values(

            array_filter(

                $keywords,

                function($w){

                    return strlen($w)>=2;

                }

            )

        );

        return [

            "intent"=>"search",

            "keywords"=>$keywords,

            "exclude"=>$exclude,

            "strict"=>$strict,

            "raw"=>$question

        ];

    }

}