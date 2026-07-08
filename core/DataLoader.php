<?php

class DataLoader{

    private static $cache = [];

    private static function load($file){

        if(isset(self::$cache[$file])){
            return self::$cache[$file];
        }

        $path = dirname(__DIR__)."/data/".$file;

        if(!file_exists($path)){
            return [];
        }

        self::$cache[$file] = json_decode(
            file_get_contents($path),
            true
        );

        return self::$cache[$file];

    }

    public static function semanticGroups(){

      return self::loadJson("semantic-groups.json");

    }

    public static function technologies(){

        return self::loadJson("technologies.json");

    }

    public static function intents(){

        return self::loadJson("intents.json");

    }
    
   private static function loadJson($file){

    return self::loadJson($file);

}

}