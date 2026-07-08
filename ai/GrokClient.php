<?php

class GrokClient{

    public static function ask($prompt){

        $payload = [

            "model" => GROK_MODEL,

            "messages" => [

                [

                    "role" => "user",

                    "content" => $prompt

                ]

            ],

            "temperature" => 0.3,

            "max_tokens" => 1500

        ];

        $ch = curl_init();

        curl_setopt_array($ch,[

            CURLOPT_URL => "https://api.x.ai/v1/chat/completions",

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_POST => true,

            CURLOPT_HTTPHEADER => [

                "Authorization: Bearer ".GROK_API_KEY,

                "Content-Type: application/json"

            ],

            CURLOPT_POSTFIELDS => json_encode($payload),

            CURLOPT_CONNECTTIMEOUT => 10,

            CURLOPT_TIMEOUT => 60

        ]);

        $response = curl_exec($ch);

        $http = curl_getinfo($ch,CURLINFO_HTTP_CODE);

        $error = curl_error($ch);

        curl_close($ch);

        if($error){

            return [

                "success"=>false,

                "message"=>$error

            ];

        }

        if($http!=200){

            return [

                "success"=>false,

                "message"=>$response

            ];

        }

        $json = json_decode($response,true);

        if(

            !isset($json["choices"][0]["message"]["content"])

        ){

            return [

                "success"=>false,

                "message"=>"Empty AI response"

            ];

        }

        return [

            "success"=>true,

            "answer"=>$json["choices"][0]["message"]["content"]

        ];

    }

}