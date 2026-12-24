<?php

namespace Tests\Unit;

use App\Services\InstallmentCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class InstallmentCalculatorTest extends TestCase
{
    public static function installmentCases(): array
    {
        return [
            'even division' => [1_200_000, 3, [400_000, 400_000, 400_000]],
            'TC-13 uneven division' => [1_000, 3, [334, 333, 333]],
        ];
    }

    #[DataProvider('installmentCases')]
    public function test_it_splits_the_total_exactly(int $total, int $parts, array $expected): void
    {
        $result = (new InstallmentCalculator)->split($total, $parts);

        $this->assertSame($expected, $result);
        $this->assertSame($total, array_sum($result));
    }

    public static function invalidInstallmentCases(): array
    {
        return [
            'TC-14 parts zero' => [1_000, 0],
            'TC-14 parts over 12' => [1_000, 13],
            'TC-14 negative total' => [-1, 3],
        ];
    }

    #[DataProvider('invalidInstallmentCases')]
    public function test_it_rejects_invalid_installment_inputs(int $total, int $parts): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new InstallmentCalculator)->split($total, $parts);
    }
}