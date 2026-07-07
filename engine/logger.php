<?php

require_once dirname(__DIR__) . "/core/database.php";

class Logger{

    public static function chat($question,$answer,$source){

        global $conn;

        $question = $conn->real_escape_string($question);

        $answer = $conn->real_escape_string($answer);

        $source = $conn->real_escape_string($source);

        $conn->query(

"INSERT INTO chat_logs(

question,

answer,

source

)

VALUES(

'$question',

'$answer',

'$source'

)"

        );

    }

    public static function search(

        $question,

        $title,

        $score

    ){

        global $conn;

        $question = $conn->real_escape_string($question);

        $title = $conn->real_escape_string($title);

        $score = intval($score);

        $conn->query(

"INSERT INTO search_logs(

question,

result_title,

score

)

VALUES(

'$question',

'$title',

$score

)"

        );

    }

    public static function unanswered($question){

        global $conn;

        $question = trim($question);

        $normalized = strtolower($question);

        $question =

$conn->real_escape_string($question);

        $normalized =

$conn->real_escape_string($normalized);

        $check =

$conn->query(

"SELECT id,

asked_count

FROM unanswered_questions

WHERE normalized_question='$normalized'"

);

        if($check->num_rows){

            $row =

$check->fetch_assoc();

            $count =

$row["asked_count"]+1;

            $conn->query(

"UPDATE unanswered_questions

SET

asked_count=$count,

last_seen=NOW()

WHERE id=".$row["id"]

);

        }

        else{

            $conn->query(

"INSERT INTO unanswered_questions(

question,

normalized_question

)

VALUES(

'$question',

'$normalized'

)"

);

        }

    }

    public static function cache(

        $question,

        $answer,

        $provider

    ){

        global $conn;

        $question =

$conn->real_escape_string($question);

        $normalized =

$conn->real_escape_string(

strtolower($question)

);

        $answer =

$conn->real_escape_string($answer);

        $provider =

$conn->real_escape_string($provider);

        $conn->query(

"INSERT INTO ai_cache(

question,

normalized_question,

answer,

provider

)

VALUES(

'$question',

'$normalized',

'$answer',

'$provider'

)"

);

    }

}