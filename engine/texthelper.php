<?php

class TextHelper{

    public static function bestParagraph($content,$question){

        $content = strip_tags($content);

        $paragraphs = preg_split(
            '/\n\s*\n/',
            $content
        );

        if(count($paragraphs)==1){

            $paragraphs = preg_split(
                '/(?<=\.)\s+/',
                $content
            );

        }

        $words = preg_split(
            '/\s+/',
            strtolower($question)
        );

        $best = "";
        $score = 0;

        foreach($paragraphs as $para){

            $points = 0;

            foreach($words as $word){

                if(strlen($word)<3)
                    continue;

                if(stripos($para,$word)!==false){

                    $points++;

                }

            }

            if($points>$score){

                $score = $points;
                $best = trim($para);

            }

        }

        if($best==""){

            $best = substr(
                $content,
                0,
                400
            );

        }

        // return $best;
        $best = self::highlight(
    $best,
    $question
);

return $best;

    }


private static function highlight($text,$question){

    $words = preg_split(
        '/\s+/',
        trim($question)
    );

    foreach($words as $word){

        if(strlen($word)<3)
            continue;

        $text = preg_replace(

            "/(".preg_quote($word,"/").")/i",

            "<b style='color:#ff6600'>$1</b>",

            $text

        );

    }

    return $text;

}
  public static function firstImage($html){

    preg_match(
        '/<img[^>]*src=["\']([^"\']+)["\']/i',
        $html,
        $match
    );

    return $match[1] ?? "";

}
}

