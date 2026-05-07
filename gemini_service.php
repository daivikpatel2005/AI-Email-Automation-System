<?php

require_once "config.php";

function generateEmails($names, $prompt)
{

    $url = "https://generativelanguage.googleapis.com/v1beta/models/"
        . GEMINI_MODEL .
        ":generateContent?key=" . GEMINI_API_KEY;

    $nameList = implode(", ", $names);

    $fullPrompt = $prompt .
        "\n\nRecipients: " . $nameList .
        "\nWrite a personalized email for each person.";

    $data = [
        "contents" => [
            [
                "parts" => [
                    [
                        "text" => $fullPrompt
                    ]
                ]
            ]
        ]
    ];

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json"
    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        return "Curl Error: " . curl_error($ch);
    }

    curl_close($ch);

    $result = json_decode($response, true);

    if (isset($result["error"])) {
        return "API Error: " . $result["error"]["message"];
    }

    if (isset($result["candidates"][0]["content"]["parts"][0]["text"])) {
        return $result["candidates"][0]["content"]["parts"][0]["text"];
    }

    return "AI response not generated.";
}
?>