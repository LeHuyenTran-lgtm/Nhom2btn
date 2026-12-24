<?php

namespace Tests\Unit;

use App\Services\TuitionCalculator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TuitionCalculatorTest extends TestCase
{
    public static function tuitionCases(): array
    {
        return [
            'ordinary tuition' => [4, 0, 1_800_000, 1_800_000],
            'ordinary tuition with credit balance' => [4, 100_000, 1_800_000, 1_700_000],

            // Thêm 2 dòng này cho TC-12:
            'TC-12 credit balance exceeds base tuition' => [3, 1_400_000, 1_350_000, 0],
            'TC-12 negative credits and balance clamped to zero' => [-2, -500, 0, 0],
        ];
    }

    #[DataProvider('tuitionCases')]
    public function test_it_matches_sample_cases(
        int $credits,
        int $creditBalance,
        int $expectedBase,
        int $expectedTotal,
    ): void {
        $result = (new TuitionCalculator)->calculate($credits, $creditBalance);

        $this->assertSame($expectedBase, $result['base']);
        $this->assertSame($expectedTotal, $result['total']);
    }
}