<?php
include "api_config.php";

$responseText = "";

if(isset($_POST['ask'])){

    $question = $_POST['question'];

    $data = [
        "contents" => [[
            "parts" => [[
                "text" => $question
            ]]
        ]]
    ];

    $payload = json_encode($data);

    $curl = curl_init();

    curl_setopt_array($curl, [

        // ✅ WORKING GEMINI MODEL
        CURLOPT_URL => "xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx=".$gemini_api,

        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,

        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json"
        ],

        CURLOPT_POSTFIELDS => $payload
    ]);

    $result = curl_exec($curl);

    curl_close($curl);

    $response = json_decode($result, true);

    // ✅ RESPONSE CHECK
    if(isset($response['candidates'][0]['content']['parts'][0]['text'])){

        $responseText =
        $response['candidates'][0]['content']['parts'][0]['text'];

    }else{

        $responseText = "API Error or Invalid Key";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>GovAI Assistant</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

body{
    font-family:Poppins,sans-serif;
    background:#f5f7fb;
    padding:40px;
}

.chat-box{
    max-width:700px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

h1{
    color:#0f3d91;
}

textarea{
    width:100%;
    height:120px;
    padding:15px;
    border-radius:10px;
    border:1px solid #ccc;
    font-size:15px;
}

button{
    margin-top:15px;
    width:100%;
    padding:12px;
    background:#0f3d91;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

.answer{
    margin-top:25px;
    background:#eef3ff;
    padding:20px;
    border-radius:10px;
    line-height:1.7;
}

</style>
</head>

<body>

<div class="chat-box">

<h1>🤖 GovAI Assistant</h1>

<form method="POST">

<textarea
name="question"
placeholder="Ask about jobs, exams, preparation..."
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