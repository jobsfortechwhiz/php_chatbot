<?php

define("GROK_API_KEY","YOUR_API_KEY");

define(
    "GROK_ENDPOINT",
    "https://api.x.ai/v1/chat/completions"
);

return [

    "provider"=>"grok",

    "grok_api_key"=>"",

    "temperature"=>0.2,

    "max_tokens"=>800,

    "top_articles"=>5

];