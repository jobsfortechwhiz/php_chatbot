<?php

class Fuzzy{

    private static $dictionary = null;

    private static function loadDictionary(){

        if(self::$dictionary!==null){
            return;
        }

        $file = dirname(__DIR__)."/cache/dictionary.json";

        if(file_exists($file)){

            self::$dictionary = json_decode(

                file_get_contents($file),

                true

            );

        }else{

            self::$dictionary = [];

        }

    }

    public static function correct($words){

        self::loadDictionary();

        $corrected=[];

        foreach($words as $word){

            $word = strtolower(trim($word));

            if(strlen($word)<3){

                $corrected[]=$word;

                continue;

            }

            $bestWord=$word;

            $bestDistance=999;

            foreach(self::$dictionary as $dictWord){

                $distance = levenshtein($word,$dictWord);

                if($distance<$bestDistance){

                    $bestDistance=$distance;

                    $bestWord=$dictWord;

                }

                if($distance==0){

                    break;

                }

            }

            if($bestDistance<=2){

                $corrected[]=$bestWord;

            }else{

                $corrected[]=$word;

            }

        }

        return $corrected;

    }

}