<?php

header("Content-Type: application/json");

error_reporting(E_ALL);
ini_set("display_errors",1);

require_once "../core/bootstrap.php";

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if(is_array($data) && isset($data["message"])){

    $question = trim($data["message"]);

}else{

    $question = trim($_POST["message"] ?? "");

}

if($question==""){

    echo json_encode([
        "reply"=>ResponseBuilder::error()
    ]);

    exit;

}

$questionLower = strtolower($question);

/* ---------- Greetings ---------- */

$greetings = [

    "hi",
    "hello",
    "hii",
    "hey",
    "good morning",
    "good afternoon",
    "good evening"

];

if(in_array($questionLower,$greetings)){

    $reply = ResponseBuilder::greeting();

    //Logger::chat($question,$reply,"greeting");

    echo json_encode([
        "reply"=>$reply
    ]);

    exit;

}

/* ---------- Thanks ---------- */

$thanks = [

    "thanks",
    "thank you",
    "thankyou",
    "thnx",
    "thanku"

];

if(in_array($questionLower,$thanks)){

    $reply = "😊 You're welcome!";

    //Logger::chat($question,$reply,"thanks");

    echo json_encode([
        "reply"=>$reply
    ]);

    exit;

}

/* ---------- Bye ---------- */

$bye = [

    "bye",
    "goodbye",
    "see you",
    "take care"

];

if(in_array($questionLower,$bye)){

    $reply = "👋 Have a great day.";

    //Logger::chat($question,$reply,"bye");

    echo json_encode([
        "reply"=>$reply
    ]);

    exit;

}

/* ---------- Intent ---------- */

$intent = Intents::detect($question);

if($intent=="payment"){

    $reply = Cards::payment();

    //Logger::chat($question,$reply,"payment");

    echo json_encode([
        "reply"=>$reply
    ]);

    exit;

}

if($intent=="tutor"){

    $reply = Cards::tutor();

    //Logger::chat($question,$reply,"tutor");

    echo json_encode([
        "reply"=>$reply
    ]);

    exit;

}

if($intent=="contact"){

    $reply = Cards::contact();

    //Logger::chat($question,$reply,"contact");

    echo json_encode([
        "reply"=>$reply
    ]);

    exit;

}

/* ---------- Search ---------- */

$result = SearchEngine::search($question);

if(!empty($result)){

    $reply = Cards::article(

$result["title"],
$result["answer"],
$result["slug"],
$result["image"]

);

    if(!empty($result["related"])){

    $reply .= "

<div class='related-heading'>

More Articles

</div>

";

        foreach($result["related"] as $row){

            $reply .= Cards::articleMini(

                $row["title"],
                $row["slug"]

            );

        }

    }

    echo json_encode([

        "reply"=>$reply

    ]);

    exit;

}

/* ---------- No Result ---------- */

Logger::unanswered($question);

echo json_encode([

    "reply"=>ResponseBuilder::noResult()

]);

exit;