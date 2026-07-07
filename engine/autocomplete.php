<?php

require_once __DIR__."/../core/database.php";

class AutoComplete{

   public static function suggest($text){

    global $conn;

    $text = strtolower(trim($text));

    if(strlen($text)<2){
        return [];
    }

    $results=[];

    foreach(["blogs","pages"] as $table){

        if($table=="blogs"){

            $sql="SELECT title,labels FROM blogs";

        }else{

            $sql="SELECT title FROM pages";

        }

        $query=$conn->query($sql);

        while($row=$query->fetch_assoc()){

          $searchText = strtolower(

    ($row["title"] ?? "")." ".
    ($row["labels"] ?? "")

);

if(
    preg_match(
        '/(^|[^a-z0-9])'.preg_quote($text,'/').'/i',
        $searchText
    )
){

    $results[] = $row["title"];

}
            $matched=false;

            foreach(preg_split('/[\s,]+/',$searchText) as $word){

                if(strpos($word,$text)===0){

                    $matched=true;
                    break;

                }

            }

            if($matched){

                $results[]=$row["title"];

            }

        }

    }

    $results=array_unique($results);

    natcasesort($results);

    return array_slice(array_values($results),0,8);

}
}