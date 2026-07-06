<?php

error_reporting(E_ALL);
ini_set("display_errors",1);

echo "1<br>";

require_once "database.php";
echo "2<br>";

require_once "logger.php";
echo "3<br>";

require_once "cards.php";
echo "4<br>";

require_once "responsebuilder.php";
echo "5<br>";

require_once "searchhelper.php";
echo "6<br>";

require_once "search-engine.php";
echo "7<br>";

require_once "intents.php";
echo "8<br>";

exit;


//require_once "database.php";
//require_once "logger.php";

//require_once "responsebuilder.php";

//require_once "search-engine.php";

//require_once "intents.php";
//$question = strtolower(trim($question));

$data = json_decode(

file_get_contents("php://input"),

true

);

$question = trim(

$data["message"] ?? ""

);

if($question==""){

echo json_encode([

"reply"=>ResponseBuilder::error()

]);

exit;

}

$lower = strtolower($question);

$greetings=[

"hi",

"hello",

"hey",

"good morning",

"good afternoon",

"good evening"

];

foreach($greetings as $g){

    if($lower==$g){

        $reply =
        ResponseBuilder::greeting();

        Logger::chat(

        $question,

        $reply,

        "greeting"

        );

        echo json_encode([

        "reply"=>$reply

        ]);

        exit;

    }

}

$bye=[

"bye",

"goodbye",

"see you",

"take care"

];

foreach($bye as $g){

    if($lower==$g){

        $reply="👋 Have a great day.";

        Logger::chat(

        $question,

        $reply,

        "bye"

        );

        echo json_encode([

        "reply"=>$reply

        ]);

        exit;

    }

}
$thanks=[

"thanks",

"thank you",

"thnx",

"thanku"

];

foreach($thanks as $g){

    if($lower==$g){

        $reply="😊 You're welcome.";

        Logger::chat(

        $question,

        $reply,

        "thanks"

        );

        echo json_encode([

        "reply"=>$reply

        ]);

        exit;

    }

}

if(
preg_match(
'/^(hi|hii|hiii|hello|hey|heyy|hola|good morning|good afternoon|good evening|good night|morning|afternoon|evening|thanks|thank you|thankyou|thnx|ty|bye|goodbye|see you|see ya|take care|tc)$/i',
$question
)){

    $reply = "";

    switch($question){

        case "hi":
        case "hii":
        case "hello":
        case "hey":

            $reply =
"👋 Hello! Welcome to <b>JobsForTechWhiz</b>.<br><br>
Ask me anything about Java, Spring Boot, PHP, Android, Cloud, DevOps, HR interview questions, Programming or our learning resources.";

        break;

        case "good morning":

            $reply =
"🌞 Good Morning! Hope you're having a productive day. How can I help you today?";

        break;

        case "good afternoon":

            $reply =
"☀️ Good Afternoon! What would you like to learn today?";

        break;

        case "good evening":

            $reply =
"🌇 Good Evening! I'm here to help with interview preparation and technical questions.";

        break;

        case "good night":

            $reply =
"🌙 Good Night! Wishing you success in your learning journey.";

        break;

        case "thanks":
        case "thankyou":
        case "thank you":

            $reply =
"😊 You're welcome! If you need help with interview preparation, programming, DevOps, Cloud, Android, PHP or Java, just ask.";

        break;

        case "bye":
        case "goodbye":
        case "see you":

            $reply =
"👋 Goodbye! Have a wonderful day. Feel free to visit again whenever you need technical help.";

        break;

    }

    echo json_encode([
        "reply"=>$reply
    ]);

    exit;

}

$smallTalk = [

"how are you" =>
"😊 I'm doing great! I'm here to help you with Java, Spring Boot, PHP, Android, DevOps, Cloud, AI, Interview preparation and everything available on JobsForTechWhiz.",

"who are you" =>
"🤖 I'm the JobsForTechWhiz AI Assistant. I can answer questions from the learning resources available on this website and also assist with general technical questions.",

"what are you" =>
"I'm your AI learning assistant for JobsForTechWhiz.",

"what can you do" =>
"I can help you find articles, explain programming concepts, guide you through interview preparation, and answer questions related to Java, Spring Boot, Android, PHP, Cloud, DevOps, HR interviews and more.",

"help" =>
"Ask me anything related to Java, Spring Boot, PHP, Android, Cloud, DevOps, AI, HR interviews, quizzes, PDFs or website resources.",

"menu" =>
"You can ask about Programming, Java, Spring Boot, Android, PHP, Cloud, DevOps, AI, HR Interviews, quizzes, PDFs, payment, tutor booking and website information."
"how are you doing" =>
"😊 I'm doing great! Thanks for asking. How can I help you today?",

"how's it going" =>
"I'm doing well! Ready to help with interview preparation and technical questions.",

"who made you" =>
"I was developed for JobsForTechWhiz to help users quickly find learning resources and answer technical questions.",

"who created you" =>
"I was built by the JobsForTechWhiz team to assist learners and interview aspirants.",

"your name" =>
"I'm the JobsForTechWhiz AI Assistant.",

"what is your name" =>
"I'm the JobsForTechWhiz AI Assistant.",

"are you ai" =>
"Yes. I'm an AI assistant designed to answer questions using the JobsForTechWhiz knowledge base.",

"are you chatbot" =>
"Yes 😊 I'm the JobsForTechWhiz AI chatbot.",

"what can i ask" =>
"You can ask about Java, Spring Boot, Android, PHP, DevOps, Cloud, AI, HR Interviews, quizzes, PDFs, payments, tutor booking and more.",

"who is owner" =>
"JobsForTechWhiz is an educational platform focused on interview preparation and technical learning.",

"good job" =>
"😊 Thank you! I'm glad I could help.",

"awesome" =>
"😊 Happy to hear that! Feel free to ask another question.",

"nice" =>
"😊 Thank you!",

"ok" =>
"👍 Great! What would you like to learn next?",

"okay" =>
"👍 Sure! Ask me anything.",

"cool" =>
"😎 Glad you liked it!",

"great" =>
"😊 Thank you! I'm here whenever you need help.",

"love you" =>
"😊 Thank you for the kind words! I'm always happy to help.",

"thank you so much" =>
"😊 You're most welcome! Best of luck with your interview preparation.",

"good morning assistant" =>
"🌞 Good Morning! Ready to help you learn something new today.",

"good evening assistant" =>
"🌇 Good Evening! What topic would you like to explore?"
];

if(isset($smallTalk[$question])){

    echo json_encode([
        "reply"=>$smallTalk[$question]
    ]);

    exit;

}
$intent =
Intents::detect($question);

switch($intent){

case "payment":

$reply =
ResponseBuilder::payment();

Logger::chat(

$question,

$reply,

"payment"

);

echo json_encode([

"reply"=>$reply

]);

exit;

case "tutor":

$reply =
ResponseBuilder::tutor();

Logger::chat(

$question,

$reply,

"tutor"

);

echo json_encode([

"reply"=>$reply

]);

exit;

case "contact":

$reply =
ResponseBuilder::contact();

Logger::chat(

$question,

$reply,

"contact"

);

echo json_encode([

"reply"=>$reply

]);

exit;

case "search":

echo json_encode([

"reply"=>"__FOCUS_SEARCH__"

]);

exit;

}
// $intent = Intents::detect($question);

// switch($intent){

// case "payment":

// echo json_encode([
// "reply"=>"💳 Premium interview PDFs are available for purchase.<br><br><a href='https://priyanka-nigam.github.io/JobsforTechWhiz.github.io/page.html?slug=make-payment-to-buy' target='_blank' class='chat-payment-link'>Open Payment Page</a>"
// ]);
// exit;

// case "tutor":

// echo json_encode([
// "reply"=>"👨‍🏫 You can book a live class here:<br><br><a href='https://priyanka-nigam.github.io/JobsforTechWhiz.github.io/page.html?slug=book-a-tutor' target='_blank' class='chat-payment-link'>Book Classes</a>"
// ]);
// exit;

// case "contact":

// echo json_encode([
// "reply"=>"📧 Email: <a href='mailto:pnigam342@gmail.com'>pnigam342@gmail.com</a>"
// ]);
// exit;

// case "refund":

// echo json_encode([
// "reply"=>"💰 Refund policy:<br><br><a href='https://priyanka-nigam.github.io/JobsforTechWhiz.github.io/page.html?slug=cancellation-refund-policy' target='_blank'>View Refund Policy</a>"
// ]);
// exit;

// case "quiz":

// echo json_encode([
// "reply"=>"📝 Explore technical quizzes here:<br><br><a href='https://priyanka-nigam.github.io/JobsforTechWhiz.github.io/page.html?slug=quizlet' target='_blank'>Open Quiz Section</a>"
// ]);
// exit;

// case "search":

// echo json_encode([
// "reply"=>"__FOCUS_SEARCH__"
// ]);
// exit;

// }
$website = [

"contact" =>
'📧 Need help? Visit the Contact Us page or email us anytime.',

"payment" =>
'💳 You can purchase premium learning resources from the Payment page.',

"refund" =>
'💰 Refund related information is available on the Refund Policy page.',

"privacy" =>
'🔒 You can read our Privacy Policy from the website footer.',

"book tutor" =>
'👨‍🏫 You can book a live class from the Book Classes page.',

"quiz" =>
'📝 Explore our technical quizzes available on the website.',

"pdf" =>
'📚 Many interview preparation PDFs are available throughout the website.'

];

if(isset($website[$question])){

    echo json_encode([
        "reply"=>$website[$question]
    ]);

    exit;

}

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    echo json_encode([
        "reply" => "Invalid Request."
    ]);

    exit;
}

$question = trim($_POST["message"] ?? "");

if ($question == "") {

    echo json_encode([
        "reply" => "Please enter a question."
    ]);

    exit;
}

$questionLower = strtolower($question);

$sql = "SELECT * FROM faq ORDER BY priority DESC";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {

    $keywords = explode(",", strtolower($row["keywords"]));

    foreach ($keywords as $keyword) {

        $keyword = trim($keyword);

        if (
            $keyword != "" &&
            strpos($questionLower, $keyword) !== false
        ) {

            echo json_encode([
                "reply" => $row["answer"],
                "source" => "faq"
            ]);

            exit;
        }
    }
}

echo json_encode([
    "reply" => "Sorry, I couldn't find an answer.",
    "source" => "none"
]);