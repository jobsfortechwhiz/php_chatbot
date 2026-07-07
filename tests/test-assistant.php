<!DOCTYPE html>

<html>

<head>

<title>Chatbot Test</title>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="../assets/assistant.css">
<script src="../assets/assistant.js"></script>
</head>

<body>
     <div class="assistant-search">

    <input
        id="msg"
        type="text"
        placeholder="Ask anything...">

    <button id="send">

        Send

    </button>

</div>

<div id="autocomplete-box"></div>

<hr>

<div id="reply"></div>

<script>

$("#send").click(function(){

    $.ajax({

       url:"../api/assistant-api.php",

        type:"POST",

        data:{
            message:$("#msg").val()
        },

        success:function(data){

            console.log("RAW DATA:",data);

            if(typeof data==="string"){
                data=JSON.parse(data);
            }

            console.log("PARSED:",data);

            $("#reply").html(data.reply);

            console.log($("#reply").html());

        },

        error:function(xhr){

            console.log(xhr.responseText);

        }

    });

});
console.log("assistant.js loaded");
console.log($("#msg").length);
</script>

</body>

</html>