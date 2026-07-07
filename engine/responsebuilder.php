<?php
require_once __DIR__ . "/cards.php";

class ResponseBuilder{
public static function greeting(){

    return '

<div style="border:1px solid #ccc;padding:15px;background:#fff;">
<div class="chat-card">

<div class="chat-card-title">	
<h3>👋 Hello!</h3>
</div>

<div class="chat-card-body">
<p>Welcome to <b>JobsForTechWhiz</b>.</p>

<p>I can help you with Java, Spring Boot, PHP, Android and DevOps.</p>
</div></div>
</div>

';

}	
public static function article(

    $title,

    $answer,

    $slug,
$image=""

){

    return Cards::article(

        $title,

        $answer,

        $slug,
        $image

    );

}

public static function payment()
{
    return Cards::payment();
}

public static function tutor()
{
    return Cards::tutor();
}

public static function contact()
{
    return Cards::contact();
}

public static function error()
{
    return Cards::error();
}
   public static function articleMini($title,$slug){

    return Cards::articleMini(

        $title,

        $slug

    );

} 
}