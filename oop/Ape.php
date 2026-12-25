<?php

require_once "animal.php";

// Ape mewarisi Animal, tetapi jumlah kakinya 2 (tidak mengikuti default 4)
class Ape extends Animal
{
    public $legs = 2;

    public function yell()
    {
        echo "Auooo";
    }
}
