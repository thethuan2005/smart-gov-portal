<?php

class Security
{

    public static function clean($text)
    {

        return htmlspecialchars(trim($text),ENT_QUOTES,'UTF-8');

    }

}