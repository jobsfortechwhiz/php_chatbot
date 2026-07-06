<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "../core/database.php";
require_once "../engine/searchhelper.php";
require_once "../engine/texthelper.php";

//require_once "../core/search-content.php";
//echo "search-content loaded<br>";

exit;

echo "<h2>JobsForTechWhiz Pages Sync</h2>";

$pagesMetaUrl =
"https://raw.githubusercontent.com/jobsfortechwhiz/Cache-interviewPreps-/master/data/pages.json";

$pagesMeta =
json_decode(
file_get_contents($pagesMetaUrl),
true
);

if(!$pagesMeta){
die("Unable to load pages.json");
}

$totalImported=0;
$totalUpdated=0;
$totalSkipped=0;

foreach($pagesMeta as $page){

    $slug=$page["slug"];

    $jsonUrl=
"https://raw.githubusercontent.com/jobsfortechwhiz/Cache-interviewPreps-/master/data/pages/".$slug.".json";

    echo "<br>Checking : ".$slug;

    $json=
    json_decode(
    file_get_contents($jsonUrl),
    true
    );
// echo "<pre>";
// print_r(array_keys($json));
// echo "</pre>";
// exit;
    if(!$json){

        echo " ❌";
        continue;

    }

    $id=$json["id"];

 $title =
$conn->real_escape_string($json["title"]);

$index =
SearchHelper::build(
$json["content"]
);

$content =
$conn->real_escape_string(
$json["content"]
);


$searchContent =
$conn->real_escape_string(
$index["search_content"]
);

$keywords =
$conn->real_escape_string(
$index["keywords"]
);

// $plain =
// $conn->real_escape_string(
// strip_tags($json["content"])
// );
$html = $json["content"];

// Remove <script> blocks
$html = preg_replace(
'/<script\b[^>]*>(.*?)<\/script>/is',
'',
$html
);

// Remove <style> blocks
$html = preg_replace(
'/<style\b[^>]*>(.*?)<\/style>/is',
'',
$html
);

// Remove HTML tags
$plain = strip_tags($html);

// Decode HTML entities
$plain = html_entity_decode(
$plain,
ENT_QUOTES | ENT_HTML5
);

// Remove extra spaces/new lines
$plain = preg_replace(
'/\s+/',
' ',
$plain
);

$plain = trim($plain);

$plain =
$conn->real_escape_string($plain);
$url =
$conn->real_escape_string(
$json["url"] ?? ""
);

$updated = $json["updated"];

$id = $json["id"];

echo "<br>";
echo "Slug : ".$slug."<br>";
echo "ID : ".$id."<br>";
    $check=
    $conn->query(
"SELECT id,updated
FROM pages
WHERE blogger_id='$id'"
);

    if($check->num_rows){

        $row=$check->fetch_assoc();

        if($row["updated"]==$updated){

            $totalSkipped++;
            echo " ⏭";
            continue;

        }
$conn->query(
"UPDATE pages SET
title='$title',
slug='$slug',
content='$content',
plain_content='$plain',
url='$url',
updated='$updated',
search_content='$searchContent',
keywords='$keywords'
WHERE blogger_id='$id'"
);

        $totalUpdated++;
        echo " 🔄";

    }else{

       $conn->query(
"INSERT INTO pages(

blogger_id,
title,
slug,
content,
plain_content,
url,
updated,
search_content,
keywords

)

VALUES(

'$id',
'$title',
'$slug',
'$content',
'$plain',
'$url',
'$updated',
'$searchContent',
'$keywords'

)"
);

        $totalImported++;
        echo " ✅";

    }

}

echo "<hr>";

echo "Imported : ".$totalImported."<br>";
echo "Updated : ".$totalUpdated."<br>";
echo "Skipped : ".$totalSkipped;