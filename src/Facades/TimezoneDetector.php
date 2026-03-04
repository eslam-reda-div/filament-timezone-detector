<?php

namespace EslamRedaDiv\TimezoneDetector\Facades;

use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Support\Facades\Facade;

/**
 * @method static string getUserTimezone()
 * @method static string getSystemTimezone()
 * @method static string getFallbackTimezone()
 * @method static Carbon|string|null toUserTimezone(DateTimeInterface|Carbon|string|int|null $datetime, ?string $format = null, ?string $fromTimezone = null)
 * @method static Carbon|string|null toSystemTimezone(DateTimeInterface|Carbon|string|int|null $datetime, ?string $format = null, ?string $toTimezone = null)
 * @method static Carbon|string|null convertTimezone(DateTimeInterface|Carbon|string|int|null $datetime, string $fromTimezone, string $toTimezone, ?string $format = null)
 * @method static Carbon userNow()
 * @method static Carbon systemNow()
 * @method static Carbon now(?string $timezone = null)
 * @method static Carbon parse(DateTimeInterface|Carbon|string|int $datetime, ?string $timezone = null)
 * @method static bool isValidTimezone(string $timezone)
 * @method static array getAvailableTimezones()
 * @method static float getOffsetFromSystem()
 * @method static string getUserUtcOffset()
 * @method static string|null formatInUserTimezone(DateTimeInterface|Carbon|string|int|null $datetime, string $format = 'Y-m-d H:i:s', ?string $fromTimezone = null)
 * @method static Carbon fromUserInput(string $datetime, string $format = 'Y-m-d H:i:s')
 * @method static string|null forDisplay(DateTimeInterface|Carbon|string|int|null $datetime, string $format = 'M d, Y h:i A')
 * @method static Carbon|string|null forStorage(DateTimeInterface|Carbon|string|int|null $datetime, ?string $format = null)
 * @method static string|null diffForHumans(DateTimeInterface|Carbon|string|int|null $datetime)
 *
 * @see \EslamRedaDiv\TimezoneDetector\TimezoneDetector
 */
class TimezoneDetector extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \EslamRedaDiv\TimezoneDetector\TimezoneDetector::class;
    }
}
