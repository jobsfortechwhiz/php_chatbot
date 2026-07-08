<?php

class SessionMemory{

    public static function start(){

        if(session_status()==PHP_SESSION_NONE){

            session_start();

        }

    }

    public static function setTopic($topic){

        self::start();

        $_SESSION["assistant_topic"]=$topic;

    }

    public static function getTopic(){

        self::start();

        return $_SESSION["assistant_topic"] ?? "";

    }

    public static function clear(){

        self::start();

        unset($_SESSION["assistant_topic"]);

    }

}