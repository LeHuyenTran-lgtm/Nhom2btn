<?php

namespace Tests\Unit;

use App\Services\ScheduleConflictChecker;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ScheduleConflictCheckerTest extends TestCase
{
    public static function scheduleCases(): array
    {
        $existing = [['weekday' => 2, 'start_time' => '08:00', 'end_time' => '10:00']];

        return [
            'different weekday' => [$existing, ['weekday' => 3, 'start_time' => '13:00', 'end_time' => '15:00'], false],
            'same day with a clear gap' => [$existing, ['weekday' => 2, 'start_time' => '13:00', 'end_time' => '15:00'], false],
            'clear overlap' => [$existing, ['weekday' => 2, 'start_time' => '09:00', 'end_time' => '11:00'], true],

            // Thêm các TC còn thiếu:
            'TC-04 empty registered slots' => [[], ['weekday' => 2, 'start_time' => '08:00', 'end_time' => '10:00'], false],
            'TC-05 different weekday same time' => [$existing, ['weekday' => 3, 'start_time' => '08:00', 'end_time' => '10:00'], false],
            'TC-06 adjacent slots no conflict' => [$existing, ['weekday' => 2, 'start_time' => '10:00', 'end_time' => '12:00'], false],
            'TC-08 nested slot inside existing' => [$existing, ['weekday' => 2, 'start_time' => '08:30', 'end_time' => '09:30'], true],
        ];
    }

    #[DataProvider('scheduleCases')]
    public function test_it_detects_schedule_conflicts(array $existing, array $candidate, bool $expected): void
    {
        $this->assertSame($expected, (new ScheduleConflictChecker)->hasConflict($existing, $candidate));
    }

    public static function invalidScheduleCases(): array
    {
        return [
            'TC-09 reversed time range' => [[], ['weekday' => 2, 'start_time' => '10:00', 'end_time' => '08:00']],
            'TC-09 invalid time format' => [[], ['weekday' => 2, 'start_time' => '25:00', 'end_time' => '26:00']],
        ];
    }

    #[DataProvider('invalidScheduleCases')]
    public function test_it_rejects_invalid_schedule_inputs(array $existing, array $candidate): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new ScheduleConflictChecker)->hasConflict($existing, $candidate);
    }
}