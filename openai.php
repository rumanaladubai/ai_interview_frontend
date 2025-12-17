<?php
function ai_generate_questions($title, $category) {

    $apiKey = "YOUR_API_KEY";

    $prompt = "Generate 10 interview questions for a $category role titled: $title. 
    Return only a JSON list of strings.";

    $data = [
        "model" => "gpt-4.1",
        "messages" => [
            ["role" => "user", "content" => $prompt]
        ]
    ];

    $curl = curl_init("https://api.openai.com/v1/chat/completions");
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "Authorization: Bearer $apiKey"
        ],
        CURLOPT_POSTFIELDS => json_encode($data)
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    $json = json_decode($response, true);

    return json_decode($json['choices'][0]['message']['content'], true);
}
?>
