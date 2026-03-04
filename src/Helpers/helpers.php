<?php

use EslamRedaDiv\TimezoneDetector\TimezoneDetector;

if (!function_exists('user_timezone')) {
    /**
     * Get the current user's detected timezone.
     *
     * @return string The IANA timezone identifier (e.g., 'America/New_York')
     */
    function user_timezone(): string
    {
        return app(TimezoneDetector::class)->getUserTimezone();
    }
}

if (!function_exists('system_timezone')) {
    /**
     * Get the system/database timezone.
     *
     * @return string The IANA timezone identifier
     */
    function system_timezone(): string
    {
        return app(TimezoneDetector::class)->getSystemTimezone();
    }
}

if (!function_exists('to_user_timezone')) {
    /**
     * Convert a datetime to the user's timezone.
     *
     * @param  DateTimeInterface|\Carbon\Carbon|\Carbon\CarbonImmutable|string|int|null  $datetime
     * @param  string|null  $format  Optional format string. If provided, returns a formatted string.
     * @param  string|null  $fromTimezone  Source timezone (defaults to system timezone)
     * @return \Carbon\Carbon|string|null
     */
    function to_user_timezone(
        DateTimeInterface|\Carbon\Carbon|\Carbon\CarbonImmutable|string|int|null $datetime,
        ?string $format = null,
        ?string $fromTimezone = null,
    ): \Carbon\Carbon|string|null {
        return app(TimezoneDetector::class)->toUserTimezone($datetime, $format, $fromTimezone);
    }
}

if (!function_exists('to_system_timezone')) {
    /**
     * Convert a datetime from the user's timezone to the system timezone.
     *
     * @param  DateTimeInterface|\Carbon\Carbon|\Carbon\CarbonImmutable|string|int|null  $datetime
     * @param  string|null  $format  Optional format string. If provided, returns a formatted string.
     * @param  string|null  $toTimezone  Target timezone (defaults to system timezone)
     * @return \Carbon\Carbon|string|null
     */
    function to_system_timezone(
        DateTimeInterface|\Carbon\Carbon|\Carbon\CarbonImmutable|string|int|null $datetime,
        ?string $format = null,
        ?string $toTimezone = null,
    ): \Carbon\Carbon|string|null {
        return app(TimezoneDetector::class)->toSystemTimezone($datetime, $format, $toTimezone);
    }
}

if (!function_exists('convert_timezone')) {
    /**
     * Convert a datetime between two timezones.
     *
     * @param  DateTimeInterface|\Carbon\Carbon|\Carbon\CarbonImmutable|string|int|null  $datetime
     * @param  string  $from  Source timezone
     * @param  string  $to  Target timezone
     * @param  string|null  $format  Optional format string
     * @return \Carbon\Carbon|string|null
     */
    function convert_timezone(
        DateTimeInterface|\Carbon\Carbon|\Carbon\CarbonImmutable|string|int|null $datetime,
        string $from,
        string $to,
        ?string $format = null,
    ): \Carbon\Carbon|string|null {
        return app(TimezoneDetector::class)->convertTimezone($datetime, $from, $to, $format);
    }
}

if (!function_exists('user_now')) {
    /**
     * Get the current time in the user's timezone.
     *
     * @return \Carbon\Carbon
     */
    function user_now(): \Carbon\Carbon
    {
        return app(TimezoneDetector::class)->userNow();
    }
}

if (!function_exists('format_user_datetime')) {
    /**
     * Format a datetime for display in the user's timezone.
     *
     * @param  DateTimeInterface|\Carbon\Carbon|\Carbon\CarbonImmutable|string|int|null  $datetime
     * @param  string  $format
     * @return string|null
     */
    function format_user_datetime(
        DateTimeInterface|\Carbon\Carbon|\Carbon\CarbonImmutable|string|int|null $datetime,
        string $format = 'M d, Y h:i A',
    ): ?string {
        return app(TimezoneDetector::class)->forDisplay($datetime, $format);
    }
}

if (!function_exists('diff_for_humans_user')) {
    /**
     * Get a "diff for humans" string in the user's timezone.
     *
     * @param  DateTimeInterface|\Carbon\Carbon|\Carbon\CarbonImmutable|string|int|null  $datetime
     * @return string|null
     */
    function diff_for_humans_user(
        DateTimeInterface|\Carbon\Carbon|\Carbon\CarbonImmutable|string|int|null $datetime,
    ): ?string {
        return app(TimezoneDetector::class)->diffForHumans($datetime);
    }
}
