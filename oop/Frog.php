<?php

require_once "animal.php";

// Frog mewarisi (extends) Animal: legs = 4 dan cold_blooded = "no"
class Frog extends Animal
{
    public function jump()
    {
        echo "Hop Hop";
    }
}
