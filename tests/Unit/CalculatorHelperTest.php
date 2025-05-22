<?php

namespace Tests\Unit;

use App\Helpers\CalculatorHelper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CalculatorHelperTest extends TestCase
{
    public function testPerkalian(){
        $this->assertEquals(4, CalculatorHelper::perkalian(a: 2, b: 2));
    }


    public function testMultiplePerkalian()
    {
        $cases = [
            [2, 2, 4],
            [3, 2, 6],
            [5, 2, 10]
        ];

        foreach ($cases as [$a, $b, $expected]) {
            $this->assertEquals($expected, CalculatorHelper::perkalian($a, $b));
        }
    }


    public function testAddition()
    {
        $this->assertEquals(5, CalculatorHelper::add(2, 3));
    }

    public function testSubtraction()
    {
        $this->assertEquals(1, CalculatorHelper::subtract(4, 3));
    }

    public function testMultipleTestCase()
    {
        $cases = [
            [2, 3, 5],
            [0, 0, 0],
            [-1, 1, 0],
            [10, 5, 15],
        ];

        foreach ($cases as [$a, $b, $expected]) {
            $this->assertEquals($expected, CalculatorHelper::add($a, $b), "Failed on: $a + $b");
        }
    }


    // Alternatif DRY (Dont Repeat Yourself)
    #[DataProvider('additionProvider')]
    public function testAdditionWithDataProvider($a, $b, $expected)
    {
        $this->assertEquals($expected, CalculatorHelper::add($a, $b));
    }

    public static function additionProvider()
    {
        return [
            [2, 3, 5],
            [0, 0, 0],
            [-1, 1, 0],
            [10, 5, 15],
        ];
    }

    public function testMultiplyWithZero()
    {
        // 0 dikali bilangan positif
        $result1 = CalculatorHelper::perkalian(0, 100);
        $this->assertEquals(0, $result1, "0 * 100 harusnya 0");

        // bilangan positif dikali 0
        $result2 = CalculatorHelper::perkalian(100, 0);
        $this->assertEquals(0, $result2, "100 * 0 harusnya 0");

        // 0 dikali bilangan negatif
        $result3 = CalculatorHelper::perkalian(0, -50);
        $this->assertEquals(0, $result3, "0 * -50 harusnya 0");

        // bilangan negatif dikali 0
        $result4 = CalculatorHelper::perkalian(-50, 0);
        $this->assertEquals(0, $result4, "-50 * 0 harusnya 0");

        // 0 dikali 0
        $result5 = CalculatorHelper::perkalian(0, 0);
        $this->assertEquals(0, $result5, "0 * 0 harusnya 0");
    }
}
