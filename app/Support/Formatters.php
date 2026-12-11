<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class Formatters
{
    public static function date(mixed $value): string
    {
        if (blank($value)) {
            return '-';
        }

        return self::toCarbon($value)->translatedFormat('j M Y');
    }

    public static function datetime(mixed $value): string
    {
        if (blank($value)) {
            return '-';
        }

        return self::toCarbon($value)->translatedFormat('j M Y H:i');
    }

    public static function number(mixed $value): string
    {
        return number_format((float) $value, 0, ',', '.');
    }

    private static function toCarbon(mixed $value): CarbonInterface
    {
        return $value instanceof CarbonInterface
            ? $value->copy()->locale('id')
            : Carbon::parse($value)->locale('id');
    }
}
