<?php

class Context{

    public static function enrich($query){

        $topic=SessionMemory::getTopic();

        if(empty($topic))
            return $query;

        $generic=[

            "question",
            "questions",
            "interview",
            "notes",
            "pdf",
            "tutorial",
            "examples",
            "commands",
            "code"

        ];

        foreach($generic as $word){

            if(in_array($word,$query["keywords"])){

                array_unshift(

                    $query["keywords"],

                    $topic

                );

                break;

            }

        }

        return $query;

    }

}