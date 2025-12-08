<?php

namespace App\Helper;

use DateTimeImmutable;

class DatePeriod
{
    public DateTimeImmutable $startDate;
    public DateTimeImmutable $endDate;

    public function __construct(DateTimeImmutable $startDate, DateTimeImmutable $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public static function today(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }

    public static function year(): int
    {
        return (int)self::today()->format('Y');
    }

    private static function makePeriod(string $start, string $end): self
    {
        return new self(
            (new DateTimeImmutable($start))->setTime(0, 0, 0),
            (new DateTimeImmutable($end))->setTime(23, 59, 59)
        );
    }

    private static function makeQuartet(int $num): self
    {
        $year = self::year();
        switch ($num) {
            case 1: return self::makePeriod("$year-01-01", "$year-03-31");
            case 2: return self::makePeriod("$year-04-01", "$year-06-30");
            case 3: return self::makePeriod("$year-07-01", "$year-09-30");
            case 4: return self::makePeriod("$year-10-01", "$year-12-31");
        }
        throw new \InvalidArgumentException("Invalid quarter number: $num");
    }

    public static function currentQuartet(): self
    {
        $month = (int)self::today()->format('n');
        if ($month <= 3) return self::makeQuartet(1);
        if ($month <= 6) return self::makeQuartet(2);
        if ($month <= 9) return self::makeQuartet(3);
        return self::makeQuartet(4);
    }

    public static function previousQuartet(): self
    {
        $prevEnd = (clone self::currentQuartet()->startDate)->modify('-1 day');
        $prevStart = (clone $prevEnd)->modify('-2 months')->modify('first day of this month');
        return new self($prevStart, $prevEnd);
    }

    public static function currentWeek(): self
    {
        $today = self::today();
        return self::makePeriod(
            $today->modify('monday this week')->format('Y-m-d'),
            $today->modify('sunday this week')->format('Y-m-d')
        );
    }

    public static function previousWeek(): self
    {
        $today = self::today();
        return self::makePeriod(
            $today->modify('monday last week')->format('Y-m-d'),
            $today->modify('sunday last week')->format('Y-m-d')
        );
    }

    public static function currentMonth(): self
    {
        $today = self::today();
        return self::makePeriod(
            $today->modify('first day of this month')->format('Y-m-d'),
            $today->modify('last day of this month')->format('Y-m-d')
        );
    }

    public static function previousMonth(): self
    {
        $today = self::today();
        return self::makePeriod(
            $today->modify('first day of last month')->format('Y-m-d'),
            $today->modify('last day of last month')->format('Y-m-d')
        );
    }

    public static function currentYear(): self
    {
        $year = self::year();
        return self::makePeriod("$year-01-01", "$year-12-31");
    }

    public static function previousYear(): self
    {
        $year = self::year() - 1;
        return self::makePeriod("$year-01-01", "$year-12-31");
    }

    public static function relativeDays(string $days): self
    {
        $today = self::today();
        return self::makePeriod(
            $today->modify("-$days days")->format('Y-m-d'),
            $today->format('Y-m-d')
        );
    }

    public static function __callStatic($name, $arguments): ?self
    {
        $method = ltrim($name, '$');

        if (method_exists(self::class, $method)) {
            return call_user_func_array([self::class, $method], $arguments);
        }

        return null;
    }

    public static function isDate(string $value): bool
    {
        try {
            new \DateTimeImmutable($value);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

}
