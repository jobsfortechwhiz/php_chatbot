<?php

class Reasoning{

    public static function detect($question){

        $question = strtolower(trim($question));

        $rules = DataLoader::load("reasoning.json");

        foreach($rules as $type=>$keywords){

            foreach($keywords as $keyword){

                if(stripos($question,$keyword)!==false){

                    return $type;

                }

            }

        }

        return "SEARCH";

    }

}