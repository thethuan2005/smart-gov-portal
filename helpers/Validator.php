<?php

class Validator
{

    public static function required($value)
    {

        return trim($value)!=="";

    }

}