<?php

namespace EslamRedaDiv\TimezoneDetector;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use DateTimeZone;
use Exception;
use Illuminate\Support\Facades\Session;

class TimezoneDetector
{
    /**
     * Get the user's detected timezone.
     */
    public function getUserTimezone(): string
    {
        $sessionKey = config('timezone-detector.session_key', 'user_timezone');

        return Session::get($sessionKey, $this->getFallbackTimezone());
    }

    /**
     * Get the system/database timezone.
     */
    public function getSystemTimezone(): string
    {
        return config('timezone-detector.system_timezone', config('app.timezone', 'UTC'));
    }

    /**
     * Get the fallback timezone (used when user timezone is not yet detected).
     */
    public function getFallbackTimezone(): string
    {
        return config('timezone-detector.fallback_timezone', config('app.timezone', 'UTC'));
    }

    /**
     * Convert a datetime to the user's timezone.
     *
     * @param  DateTimeInterface|Carbon|CarbonImmutable|string|int|null  $datetime
     * @param  string|null  $format  Optional format to return as string
     * @param  string|null  $fromTimezone  Source timezone (defaults to system timezone)
     * @return Carbon|string|null
     */
    public function toUserTimezone(
        DateTimeInterface|Carbon|CarbonImmutable|string|int|null $datetime,
        ?string $format = null,
        ?string $fromTimezone = null,
    ): Carbon|string|null {
        if ($datetime === null) {
            return null;
        }

        $fromTimezone = $fromTimezone ?? $this->getSystemTimezone();
        $toTimezone = $this->getUserTimezone();

        return $this->convertTimezone($datetime, $fromTimezone, $toTimezone, $format);
    }

    /**
     * Convert a datetime from the user's timezone to the system timezone.
     *
     * @param  DateTimeInterface|Carbon|CarbonImmutable|string|int|null  $datetime
     * @param  string|null  $format  Optional format to return as string
     * @param  string|null  $toTimezone  Target timezone (defaults to system timezone)
     * @return Carbon|string|null
     */
    public function toSystemTimezone(
        DateTimeInterface|Carbon|CarbonImmutable|string|int|null $datetime,
        ?string $format = null,
        ?string $toTimezone = null,
    ): Carbon|string|null {
        if ($datetime === null) {
            return null;
        }

        $fromTimezone = $this->getUserTimezone();
        $toTimezone = $toTimezone ?? $this->getSystemTimezone();

        return $this->convertTimezone($datetime, $fromTimezone, $toTimezone, $format);
    }

    /**
     * Convert a datetime between any two timezones.
     *
     * @param  DateTimeInterface|Carbon|CarbonImmutable|string|int|null  $datetime
     * @param  string  $fromTimezone  Source timezone
     * @param  string  $toTimezone  Target timezone
     * @param  string|null  $format  Optional format to return as string
     * @return Carbon|string|null
     */
    public function convertTimezone(
        DateTimeInterface|Carbon|CarbonImmutable|string|int|null $datetime,
        string $fromTimezone,
        string $toTimezone,
        ?string $format = null,
    ): Carbon|string|null {
        if ($datetime === null) {
            return null;
        }

        $carbon = $this->parseDateTime($datetime, $fromTimezone);

        $converted = $carbon->setTimezone($toTimezone);

        if ($format !== null) {
            return $converted->format($format);
        }

        return $converted;
    }

    /**
     * Get the current time in the user's timezone.
     */
    public function userNow(): Carbon
    {
        return Carbon::now($this->getUserTimezone());
    }

    /**
     * Get the current time in the system timezone.
     */
    public function systemNow(): Carbon
    {
        return Carbon::now($this->getSystemTimezone());
    }

    /**
     * Get the current time in a specific timezone.
     */
    public function now(?string $timezone = null): Carbon
    {
        return Carbon::now($timezone ?? $this->getUserTimezone());
    }

    /**
     * Parse a datetime value into a Carbon instance with the given timezone.
     *
     * @param  DateTimeInterface|Carbon|CarbonImmutable|string|int  $datetime
     * @param  string|null  $timezone
     */
    public function parse(
        DateTimeInterface|Carbon|CarbonImmutable|string|int $datetime,
        ?string $timezone = null,
    ): Carbon {
        return $this->parseDateTime($datetime, $timezone);
    }

    /**
     * Check if a timezone string is valid.
     */
    public function isValidTimezone(string $timezone): bool
    {
        try {
            new DateTimeZone($timezone);

            return true;
        } catch (Exception) {
            return false;
        }
    }

    /**
     * Get all available timezone identifiers.
     *
     * @return array<string>
     */
    public function getAvailableTimezones(): array
    {
        return DateTimeZone::listIdentifiers();
    }

    /**
     * Get the offset (in hours) between user timezone and system timezone.
     */
    public function getOffsetFromSystem(): float
    {
        $userTz = new DateTimeZone($this->getUserTimezone());
        $systemTz = new DateTimeZone($this->getSystemTimezone());

        $now = new \DateTime('now', $userTz);
        $userOffset = $userTz->getOffset($now);
        $systemOffset = $systemTz->getOffset($now);

        return ($userOffset - $systemOffset) / 3600;
    }

    /**
     * Get the UTC offset string for the user timezone (e.g., "+05:30", "-08:00").
     */
    public function getUserUtcOffset(): string
    {
        return Carbon::now($this->getUserTimezone())->format('P');
    }

    /**
     * Format a datetime in the user's timezone.
     *
     * @param  DateTimeInterface|Carbon|CarbonImmutable|string|int|null  $datetime
     * @param  string  $format
     * @param  string|null  $fromTimezone  Source timezone (defaults to system timezone)
     */
    public function formatInUserTimezone(
        DateTimeInterface|Carbon|CarbonImmutable|string|int|null $datetime,
        string $format = 'Y-m-d H:i:s',
        ?string $fromTimezone = null,
    ): ?string {
        if ($datetime === null) {
            return null;
        }

        return $this->toUserTimezone($datetime, $format, $fromTimezone);
    }

    /**
     * Create a Carbon instance in the user's timezone and convert to system timezone.
     * Useful for converting user form input to the system timezone for storage.
     *
     * @param  string  $datetime  The datetime string in the user's local time
     * @param  string  $format  The format of the datetime string
     */
    public function fromUserInput(string $datetime, string $format = 'Y-m-d H:i:s'): Carbon
    {
        return Carbon::createFromFormat($format, $datetime, $this->getUserTimezone())
            ->setTimezone($this->getSystemTimezone());
    }

    /**
     * Convert a datetime for display to the user.
     * Shorthand for toUserTimezone with common format.
     *
     * @param  DateTimeInterface|Carbon|CarbonImmutable|string|int|null  $datetime
     * @param  string  $format
     */
    public function forDisplay(
        DateTimeInterface|Carbon|CarbonImmutable|string|int|null $datetime,
        string $format = 'M d, Y h:i A',
    ): ?string {
        return $this->toUserTimezone($datetime, $format);
    }

    /**
     * Convert a datetime for storage from user input.
     * Shorthand for toSystemTimezone.
     *
     * @param  DateTimeInterface|Carbon|CarbonImmutable|string|int|null  $datetime
     * @param  string|null  $format
     * @return Carbon|string|null
     */
    public function forStorage(
        DateTimeInterface|Carbon|CarbonImmutable|string|int|null $datetime,
        ?string $format = null,
    ): Carbon|string|null {
        return $this->toSystemTimezone($datetime, $format);
    }

    /**
     * Get a diff for humans string in the user's timezone.
     *
     * @param  DateTimeInterface|Carbon|CarbonImmutable|string|int|null  $datetime
     */
    public function diffForHumans(
        DateTimeInterface|Carbon|CarbonImmutable|string|int|null $datetime,
    ): ?string {
        if ($datetime === null) {
            return null;
        }

        $carbon = $this->parseDateTime($datetime, $this->getSystemTimezone());

        return $carbon->setTimezone($this->getUserTimezone())->diffForHumans();
    }

    /**
     * Internal helper: Parse a datetime into a Carbon instance.
     *
     * @param  DateTimeInterface|Carbon|CarbonImmutable|string|int  $datetime
     * @param  string|null  $timezone
     */
    protected function parseDateTime(
        DateTimeInterface|Carbon|CarbonImmutable|string|int $datetime,
        ?string $timezone = null,
    ): Carbon {
        if ($datetime instanceof CarbonImmutable) {
            $carbon = $datetime->toMutable();
        } elseif ($datetime instanceof Carbon) {
            $carbon = $datetime->copy();
        } elseif ($datetime instanceof DateTimeInterface) {
            $carbon = Carbon::instance($datetime);
        } elseif (is_int($datetime)) {
            $carbon = Carbon::createFromTimestamp($datetime);
        } else {
            $carbon = Carbon::parse($datetime);
        }

        // If a source timezone is provided, set it (interpreting the value in that timezone)
        if ($timezone !== null && $carbon->getTimezone()->getName() !== $timezone) {
            $carbon = $carbon->shiftTimezone($timezone);
        }

        return $carbon;
    }
}
