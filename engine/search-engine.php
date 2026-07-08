<?php

require_once __DIR__ . "/../core/database.php";
require_once __DIR__."/searchhelper.php";
require_once __DIR__."/texthelper.php";
require_once dirname(__DIR__)."/parsers/synonyms.php";
require_once dirname(__DIR__)."/parsers/stopwords.php"; 

class SearchEngine{

   public static function search($query){

        global $conn;

       $words = $query["keywords"];

$question = implode(" ", $words);

$exclude = $query["exclude"];

$strict = $query["strict"];
        $results = [];

       self::searchTable(
    "blogs",
    $words,
    $question,
    $exclude,
    $results
);
      self::searchTable(
    "pages",
    $words,
    $question,
    $exclude,
    $results
);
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

    $rank=[

        "excellent"=>5,

        "high"=>4,

        "medium"=>3,

        "low"=>2,

        "none"=>1

    ];

    if(

        $rank[$a["confidence"]]

        ==

        $rank[$b["confidence"]]

    ){

        return $b["score"] <=> $a["score"];

    }

    return

        $rank[$b["confidence"]]

        <=>

        $rank[$a["confidence"]];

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

    private static function searchTable($table,$words,$question, $exclude,&$results){

        global $conn;

        $query = $conn->query("SELECT * FROM $table");

        while($row = $query->fetch_assoc()){

            $score = 0;
        $matchedWords = 0;
            foreach($words as $word){

                $word = trim($word);

                if(strlen($word)<2){
                    continue;
                }
                    $matched = false;
                if(stripos($row["title"],$word)!==false){
                    $score += 120;
                     $matched = true;
                }

                if(isset($row["labels"]) && stripos($row["labels"],$word)!==false){
                    $score += 80; $matched = true;
                }

               if(
    isset($row["keywords"]) &&
    stripos($row["keywords"],$word)!==false
){
    $score += 5;
}

                if(isset($row["summary"]) && stripos($row["summary"],$word)!==false){
                    $score += 50; $matched = true;
                }

                if(stripos($row["search_content"],$word)!==false){
                    $score += 20; $matched = true;
                }
                    if($matched){
                     $matchedWords++;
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
         
            $slug = strtolower($row["slug"] ?? "");

           if(!empty($exclude)){

    $text = strtolower(

        $row["title"]." ".
        ($row["labels"] ?? "")." ".
        ($row["keywords"] ?? "")." ".
        $row["search_content"]

    );
foreach($exclude as $bad){

    if(
        stripos($text, strtolower($bad)) !== false
    ){

        continue 2;

    }

}

}
if(count($words)>=2 && $matchedWords<2){
    continue;
}
if($score>=150){

    $row["score"] = $score;
    $row["type"] = $table;
$row["confidence"]=Confidence::evaluate(

    $score,

    $matchedWords,

    count($words)

);
    $results[] = $row;

}
            
        }

    }
 public static function searchAssistantType($type){

    global $conn;

    $results = [];

    foreach(["blogs","pages"] as $table){

       $query=$conn->query(

            "SELECT * FROM $table
             WHERE assistant_type='".$conn->real_escape_string($type)."'"

        );

        while($row = $query->fetch_assoc()){

            $row["type"] = $table;

            $results[] = $row;

        }

    }

    return $results;

}   

}