<?php
$result = SearchEngine::search($query);

if(!empty($result)){

    ...

}
else{

    $reply = Grok::ask($question);

}