<?php

namespace App\Helpers;

use Exception;

class CalculatorHelper
{
    public static function add($a, $b)
    {
        return $a + $b;
    }

    public static function subtract($a, $b)
    {
        return $a - $b;
    }

    public static function perkalian($a, $b){
        return $a * $b; // ada typo harusnya *
    }

    public function testMultiplyWithZero()
    {
        $result = CalculatorHelper::perkalian(0, 100);
        $this->assertEquals(0, $result);

        $result2 = CalculatorHelper::perkalian(100, 0);
        $this->assertEquals(0, $result2);
    }
}
