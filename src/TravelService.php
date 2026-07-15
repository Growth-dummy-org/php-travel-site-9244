<?php

namespace App;

/** Extra service layer (build variant 2). */
class TravelService
{
    public function normalize(string $name): string
    {
        return trim($name);
    }
}
