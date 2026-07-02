<?php
include "api_config.php";

$responseText = "";

if(isset($_POST['ask'])){

    $question = $_POST['question'];

    $data = [
        "messages" => [
            [
                "role" => "user",
                "content" => $question
            ]
        ],
        "model" => "llama-3.3-70b-versatile"
    ];

    $payload = json_encode($data);

    $curl = curl_init();

    curl_setopt_array($curl, [

        CURLOPT_URL => "xxxxxxxxxxxxxxxxxxxxxxxxxxx",

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_POST => true,

        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "Authorization: Bearer ".$groq_api
        ],

        CURLOPT_POSTFIELDS => $payload
    ]);

    $result = curl_exec($curl);

    curl_close($curl);

    $response = json_decode($result, true);


    if(isset($response['choices'][0]['message']['content'])){

        $responseText =
        $response['choices'][0]['message']['content'];

    }else{

        $responseText = "Groq API Error";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>GovAI Assistant</title>

<style>

body{
    font-family:Arial;
    background:#f4f7fc;
    padding:40px;
}

.chat-box{
    max-width:700px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:15px;
}

textarea{
    width:100%;
    height:120px;
    padding:15px;
}

button{
    width:100%;
    padding:12px;
    background:#0f3d91;
    color:white;
    border:none;
    margin-top:10px;
}

.answer{
    margin-top:20px;
    background:#eef3ff;
    padding:20px;
    border-radius:10px;
}

</style>
</head>

<body>

<div class="chat-box">

<h1>🤖 GovAI Assistant</h1>

<form method="POST">

<textarea
name="question"
placeholder="Ask anything..."
required></textarea>

<button name="ask">Ask AI</button>

</form>

<?php if($responseText != ""){ ?>

<div class="answer">

<?php echo nl2br($responseText); ?>

</div>

<?php } ?>

</div>

</body>
</html>