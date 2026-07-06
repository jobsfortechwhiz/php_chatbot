<?php
require_once "../core/bootstrap.php";

header("Content-Type: application/json");

$q = trim($_GET["q"] ?? "");

if($q==""){

    echo json_encode([]);
    exit;

}

$q =
$conn->real_escape_string($q);

$words =
preg_split('/\s+/', strtolower($q));

$where=[];

foreach($words as $w){

    if(strlen($w)<2)
        continue;

    $where[]="
title LIKE '%$w%'
OR slug LIKE '%$w%'
OR plain_content LIKE '%$w%'
";

}

if(empty($where)){

    echo json_encode([]);
    exit;

}

$sql="

SELECT

'title' AS type,

title,
slug,
url,

LEFT(plain_content,350)
AS snippet

FROM blogs

WHERE

".implode(" OR ",$where)."

LIMIT 5

";

$result=
$conn->query($sql);

$data=[];

while($row=$result->fetch_assoc()){

    $data[]=$row;

}

$sql="

SELECT

'page' AS type,

title,
slug,
url,

LEFT(plain_content,350)
AS snippet

FROM pages

WHERE

".implode(" OR ",$where)."

LIMIT 5

";

$result=
$conn->query($sql);

while($row=$result->fetch_assoc()){

    $data[]=$row;

}

echo json_encode(
$data,
JSON_PRETTY_PRINT
);