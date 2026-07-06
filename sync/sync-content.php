<?php
require_once "../core/database.php";
require_once "../engine/searchhelper.php";
require_once "../engine/texthelper.php";
echo "<h2>JobsForTechWhiz Content Sync</h2>";

$postsMetaUrl =
"https://raw.githubusercontent.com/jobsfortechwhiz/Cache-interviewPreps-/master/data/posts.json";

$postsMeta =
json_decode(
file_get_contents($postsMetaUrl),
true
);

if(!$postsMeta){

die("Unable to load posts.json");
}

$totalImported = 0;
$totalUpdated = 0;
$totalSkipped = 0;

foreach($postsMeta as $post){
   $id = $post["id"];
    
    $slug = $post["slug"];

    $jsonUrl =
"https://raw.githubusercontent.com/jobsfortechwhiz/Cache-interviewPreps-/master/data/posts/".$slug.".json";

    echo "<br>Checking : ".$slug;

    $json =
json_decode(
file_get_contents($jsonUrl),
true
);


    if(!$json){

        echo " ❌";

        continue;

    }
 $id = $json["id"];
    $title =
$conn->real_escape_string(
$json["title"]
);

    $summary =
$conn->real_escape_string(
$json["summary"]
);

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

//     $plain =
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
    $labels =
$conn->real_escape_string(
implode(",",$json["labels"])
);

    $url =
$conn->real_escape_string(
$json["url"]
);

    $published =
$json["published"];

    $updated =
$json["updated"];

    $check =
$conn->query(
"SELECT id,updated
FROM blogs
WHERE blogger_id='$id'"
);

    if($check->num_rows){

        $row =
$check->fetch_assoc();

        if($row["updated"]==$updated){

            $totalSkipped++;

            echo " ⏭";

            continue;

        }

        $conn->query(
"UPDATE blogs
SET
title='$title',
slug='$slug',
summary='$summary',
content='$content',
plain_content='$plain',
labels='$labels',
url='$url',
published='$published',
updated='$updated',
search_content='$searchContent',
keywords='$keywords'
WHERE blogger_id='$id'"
);

        $totalUpdated++;

        echo " 🔄";

    }else{

        $conn->query(
"INSERT INTO blogs
(
blogger_id,
title,
slug,
summary,
content,
plain_content,
labels,
url,
published,
updated,
search_content,
keywords
)
VALUES
(
'$id',
'$title',
'$slug',
'$summary',
'$content',
'$plain',
'$labels',
'$url',
'$published',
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

echo "Skipped : ".$totalSkipped."<br>";