<?php

function checkBadWord($text){

    $badwords=[
        "đmm",
        "đm",
        "địt",
        "lồn",
        "cặc",
        "cc",
        "đéo",
        "ngu",
        "óc chó",
        "chó chết"
    ];

    $text=mb_strtolower($text);

    foreach($badwords as $word){

        if(mb_strpos($text,$word)!==false){

            return true;

        }

    }

    return false;

}