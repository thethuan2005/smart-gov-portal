<?php

function askGemini($question)
{
    $API_KEY = "DÁN_API_KEY_CỦA_BẠN";

    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=".$API_KEY;

    $data = [
        "contents" => [
            [
                "parts" => [
                    [
                        "text" => $question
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

    curl_close($ch);

    $result = json_decode($response, true);

    if(isset($result['candidates'][0]['content']['parts'][0]['text']))
    {
        return $result['candidates'][0]['content']['parts'][0]['text'];
    }

    return "Xin lỗi, AI hiện chưa thể trả lời.";
}