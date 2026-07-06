<?php

class StopWords{

    public static function remove($text){

       $stop = [

"a","an","the",

"is","are","was","were","be","being","been",

"of","for","to","in","on","at","as","by","from",

"with","without","into","onto","over","under",

"how","what","which","when","where","why","who","whose","whom",

"can","could","should","would","will","may","might","must",

"i","me","my","mine",

"you","your","yours",

"we","our","ours",

"they","their","theirs",

"this","that","these","those",

"please","kindly",

"tell","give","show","find","search","searching",

"need","want","looking",

"about","regarding","related",

"explain","describe","define",

"learn","study","understand"

];
        $words = preg_split('/\s+/', strtolower($text));

        $result=[];

        foreach($words as $word){

            if(
                !in_array($word,$stop)
                &&
                strlen($word)>=2
            ){

                $result[]=$word;

            }

        }

        return implode(" ",$result);

    }

}