<?php

class Synonyms{

    public static function normalize($question){

        $question = strtolower($question);

        $map = [

            "di"=>"dependency injection",

            "ioc"=>"inversion of control",

            "rest api"=>"restful api",

            "rest"=>"restful",

            "core java"=>"java",

            "oops"=>"object oriented programming",

            "spring"=>"spring boot",

            "microservices"=>"microservice",

            "aws"=>"amazon web services",

            "azure"=>"microsoft azure",

            "gcp"=>"google cloud",

            "hr"=>"hr interview",

            "cv"=>"resume",

            "resume"=>"cv",

            "jdk"=>"java development kit",

            "jre"=>"java runtime environment",

            "jvm"=>"java virtual machine"

        ];

        foreach($map as $find=>$replace){

            $question = str_ireplace(
                $find,
                $replace,
                $question
            );

        }

        return $question;

    }

}