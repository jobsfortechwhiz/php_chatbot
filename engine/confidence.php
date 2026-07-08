<?php

class Confidence{

    public static function evaluate($score,$matchedWords,$totalWords){

        if($totalWords==0){
            $totalWords=1;
        }

        $coverage = $matchedWords / $totalWords;

        if($score>=600 && $coverage>=0.90){

            return "excellent";

        }

        if($score>=450 && $coverage>=0.75){

            return "high";

        }

        if($score>=300 && $coverage>=0.50){

            return "medium";

        }

        if($score>=150){

            return "low";

        }

        return "none";

    }

}