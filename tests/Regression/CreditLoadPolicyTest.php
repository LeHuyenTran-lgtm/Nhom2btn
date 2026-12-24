<?php

namespace Tests\Unit;

use App\Services\CreditLoadPolicy;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CreditLoadPolicyTest extends TestCase
{
    public static function creditCases(): array
    {
        return [
            'ordinary accepted registration' => [12, 3, true, null, 15],
            'ordinary rejected registration' => [28, 5, false, 'REG_CREDIT_LIMIT', 33],

            // Thêm 3 dòng này:
            'TC-01 boundary max 30 credits allowed' => [27, 3, true, null, 30],
            'TC-02 over max 30 credits rejected' => [28, 3, false, 'REG_CREDIT_LIMIT', 31],
            'TC-03 invalid requested credits zero' => [12, 0, false, 'REG_CREDIT_INPUT', 12],
        ];
    }

    #[DataProvider('creditCases')]
    public function test_it_evaluates_sample_credit_cases(
        int $current,
        int $requested,
        bool $allowed,
        ?string $code,
        int $total,
    ): void {
        $result = (new CreditLoadPolicy)->evaluate($current, $requested);

        $this->assertSame($allowed, $result['allowed']);
        $this->assertSame($code, $result['code']);
        $this->assertSame($total, $result['total_credits']);
        $this->assertSame(30, $result['max_credits']);
    }
}
