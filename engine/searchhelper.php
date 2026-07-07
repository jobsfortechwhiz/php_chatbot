<?php
require_once __DIR__ . "/texthelper.php";
class SearchHelper{

    public static function build($html){

        // Keep original html
        $search = $html;

        // Remove script blocks
        $search = preg_replace(
            '/<script\b[^>]*>.*?<\/script>/is',
            '',
            $search
        );

        // Remove style blocks
        $search = preg_replace(
            '/<style\b[^>]*>.*?<\/style>/is',
            '',
            $search
        );

        // Remove comments
        $search = preg_replace(
            '/<!--.*?-->/s',
            '',
            $search
        );

        $remove = [

"Thankyou for visiting my page.Please ,add a comment and follow us.",

"Thankyou for visiting my page. Please add a comment and follow us.",

"Please add a comment and follow us.",

"Download PDF ₹10",

"Download PDF",

"Buy Now",

"Book Now",

"Refund Policy",

"Privacy Policy",

"Terms & Conditions",

"Contact Us"

];

$search = str_ireplace(
$remove,
"",
$search
);
$search = preg_replace(
'/<div[^>]*class="blogger-post-footer".*?<\/div>/is',
'',
$search
);
        // Convert HTML to text
        $plain = strip_tags($search);

        // Decode entities
        $plain = html_entity_decode(
            $plain,
            ENT_QUOTES | ENT_HTML5
        );

        // Remove multiple spaces
        $plain = preg_replace(
            '/\s+/',
            ' ',
            $plain
        );

        $plain = trim($plain);

        // Build keywords
        $keywords =
        self::extractKeywords($plain);

        return [

            "plain_content"=>$plain,

            "search_content"=>$plain,

            "keywords"=>$keywords

        ];

    }

    private static function extractKeywords($text){

        $text = strtolower($text);

        $text = preg_replace(
            '/[^a-z0-9 ]/',
            ' ',
            $text
        );

        $words = explode(
            " ",
            $text
        );

        $stopWords=[

            "the","is","are","was","were",

            "a","an","and","or","to",

            "of","for","with","on",

            "in","by","at","from",

            "this","that","these",

            "those","your","our",

            "you","can","click",

            "button","page","home",

            "footer","contact",

            "privacy","policy",

            "download"

        ];

        $result=[];

        foreach($words as $word){

            $word = trim($word);

            if(strlen($word)<3)
                continue;

            if(in_array($word,$stopWords))
                continue;

            $result[]=$word;

        }

        $result=array_unique($result);

        return implode(",",$result);

    }

}