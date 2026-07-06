<?php

require_once "../core/database.php";
require_once "searchhelper.php";
require_once "texthelper.php";
require_once "../parsers/synonyms.php";
require_once "../parsers/stopwords.php";

class SearchEngine{

    public static function search($question){

        global $conn;

        $question = Synonyms::normalize($question);
        $question = StopWords::remove($question);
        $question = strtolower(trim($question));

        $words = preg_split('/\s+/', $question);

        $results = [];

        self::searchTable("blogs",$words,$question,$results);
        self::searchTable("pages",$words,$question,$results);

        if(empty($results)){
            return [];
        }

        foreach($results as &$row){

            similar_text(
                strtolower($question),
                strtolower($row["title"]),
                $percent
            );

            $row["score"] += intval($percent);

        }

        usort($results,function($a,$b){
            return $b["score"] <=> $a["score"];
        });

        $results = array_slice($results,0,5);

        foreach($results as &$row){

            $row["answer"] = TextHelper::bestParagraph(
                $row["search_content"],
                $question
            );
$row["image"] =
TextHelper::firstImage(
    $row["content"]
);
        }

        $featured = $results[0];
        $featured["related"] = [];

        for($i=1;$i<count($results);$i++){
            $featured["related"][] = $results[$i];
        }

        return $featured;

    }

    private static function searchTable($table,$words,$question,&$results){

        global $conn;

        $query = $conn->query("SELECT * FROM $table");

        while($row = $query->fetch_assoc()){

            $score = 0;

            foreach($words as $word){

                $word = trim($word);

                if(strlen($word)<2){
                    continue;
                }

                if(stripos($row["title"],$word)!==false){
                    $score += 120;
                }

                if(isset($row["labels"]) && stripos($row["labels"],$word)!==false){
                    $score += 80;
                }

                if(stripos($row["keywords"],$word)!==false){
                    $score += 70;
                }

                if(isset($row["summary"]) && stripos($row["summary"],$word)!==false){
                    $score += 50;
                }

                if(stripos($row["search_content"],$word)!==false){
                    $score += 20;
                }

            }

            if(stripos(strtolower($row["title"]),$question)!==false){
                $score += 200;
            }

            if(stripos(strtolower($row["search_content"]),$question)!==false){
                $score += 80;
            }

            if($table=="blogs"){
                $score += 10;
            }

            if($score>=150){

    $row["score"] = $score;
    $row["type"] = $table;

    $results[] = $row;

}
        }

    }

}