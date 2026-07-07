<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
class Cards{
private const SUPPORT_EMAIL = "Techchi181@gmail.com";
  
  public static function article($title,$summary,$slug,$image,$pageUrl=""){

   if($pageUrl!=""){
    $url = $pageUrl;
}else{
    $url = "https://jobsfortechwhiz.github.io/post.html?slug=".$slug;
}

    return "

<div class='chat-card article'>

<div class='chat-card-title'>

📘 {$title}

</div>
".(

$image!=""

?

"

<img

src='{$image}'

class='article-thumb'

>

"

:

""

)."
<div class='chat-card-body'>

{$summary}

</div>

<div class='chat-card-footer'>

<a
href='{$url}'
target='_blank'
class='chat-btn'
>

Read Full Article →

</a>

</div>

</div>

";

}
    
public static function articleMini($title,$slug,$pageUrl=""){

 if($pageUrl=="QUIZ_DYNAMIC"){

    $url="https://jobsfortechwhiz.github.io/quiz.html?url=".urlencode($title);

}
elseif($pageUrl!=""){

    $url=$pageUrl;

}
else{

    $url="https://jobsfortechwhiz.github.io/post.html?slug=".$slug;

}
return "

<div class='related-item'>

<div class='related-title'>

📄 {$title}

</div>

<a
href='{$url}'
target='_blank'
class='related-btn'
>

Read →

</a>

</div>

";

}
    public static function payment(){

        return "

<div class='chat-card payment'>
<div class='premium-ribbon'>
PREMIUM
</div>
<div class='chat-card-title'>

💳 Premium PDF

</div>

<div class='chat-card-body'>

Purchase Interview Preparation PDFs.

</div>

<div class='chat-card-footer'>

<a

href='https://jobsfortechwhiz.github.io/page.html?slug=make-payment-to-buy'

target='_blank'

class='chat-btn'

>

Buy Now

</a>

</div>

</div>

";

    }

    public static function tutor(){

        return "

<div class='chat-card tutor'>

<div class='chat-card-title'>

👨‍🏫 Live Tutor

</div>

<div class='chat-card-body'>

Book a Live Class with Mentor.

</div>

<div class='chat-card-footer'>

<a
href='https://jobsfortechwhiz.github.io/page.html?slug=book-a-tutor'

target='_blank'

class='chat-btn'

>

Book Tutor

</a>

</div>

</div>

";

    }


public static function contact(){

    $email = self::$supportEmail;

    return "

<div class='chat-card contact'>

<div class='chat-card-title'>

📧 Contact Support

</div>

<div class='chat-card-body'>

Need help with PDFs, payments, technical issues or tutor booking?

<br><br>

You can reach us anytime by email.

</div>

<div class='chat-card-footer'>

<a

//href='mailto:{$email}?subject=JobsForTechWhiz Support'
href='mailto:".self::SUPPORT_EMAIL."'

class='chat-btn'

>

Email Support

</a>

</div>

</div>

";

}
public static function error(){

    $email = self::$supportEmail;

    return "

<div class='chat-card error'>

<div class='chat-card-title'>

⚠️ Something went wrong

</div>

<div class='chat-card-body'>

Please try again after a few seconds.

If the problem continues, contact support.

</div>

<div class='chat-card-footer'>

<a

href='mailto:{$email}?subject=JobsForTechWhiz Support'

class='chat-btn'

>

Contact Support

</a>

</div>

</div>

";

}
   
    public static function quiz(){

return "

<div class='chat-card quiz'>

<div class='chat-card-title'>

📝 Tech Quizzes

</div>

<div class='chat-card-body'>

Practice MCQs, objective questions and technical quizzes.

</div>

</div>

";

}
    
    private static function buildUrl($row){

    // Quiz landing page
    if(($row["category"] ?? "")=="quiz"){

        return "https://jobsfortechwhiz.github.io/quiz_page.html?slug=".$row["slug"];

    }

    // Normal page
    if($row["type"]=="pages"){

        return "https://jobsfortechwhiz.github.io/page.html?slug=".$row["slug"];

    }

    // Normal blog
    return "https://jobsfortechwhiz.github.io/post.html?slug=".$row["slug"];

}
}