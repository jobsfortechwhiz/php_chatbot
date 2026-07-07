<?php
require_once "synonyms.php";
class Intents{

    public static function detect($question){

        $question = strtolower($question);
        
        $quiz = [

"quiz",
"quizzes",
"quizlet",
"mcq",
"mcqs",
"objective",
"objective questions",
"test",
"tests",
"practice test",
"mock test"

];
        foreach($quiz as $word){

    if(stripos($question,$word)!==false){

        return "quiz";

    }

}

        $intents = [

            "payment"=>[
                "payment",
                "pay",
                "buy",
                "purchase",
                "upi",
                "price",
                "pricing",
                "cost",
                "amount",
                "pdf",
                "download pdf",
                "premium"
            ],

            "tutor"=>[
                "tutor",
                "teacher",
                "mentor",
                "live class",
                "book class",
                "book tutor",
                "coaching",
                "training"
            ],

            "contact"=>[
                "contact",
                "email",
                "mail",
                "phone",
                "support",
                "helpdesk"
            ],

            "refund"=>[
                "refund",
                "cancel",
                "return",
                "money back"
            ],

            "quiz"=>[
                "quiz",
                "mcq",
                "test",
                "exam",
                "practice"
            ],

            "search"=>[
                "search",
                "find",
                "look for"
            ]

        ];

        foreach($intents as $intent=>$words){

            foreach($words as $word){

                if(stripos($question,$word)!==false){

                    return $intent;

                }

            }

        }

        return "";

    }

}