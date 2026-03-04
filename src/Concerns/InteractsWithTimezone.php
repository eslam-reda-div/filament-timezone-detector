<?php

namespace EslamRedaDiv\TimezoneDetector\Concerns;

use Carbon\Carbon;
use EslamRedaDiv\TimezoneDetector\TimezoneDetector;

/**
 * Trait for Eloquent models that need timezone conversion on datetime attributes.
 *
 * Usage:
 *   use InteractsWithTimezone;
 *
 *   // Then in your code:
 *   $model->toUserTimezone('created_at');
 *   $model->toSystemTimezone('event_time');
 *   $model->getDatetimeForUser('starts_at', 'M d, Y h:i A');
 *   $model->setDatetimeFromUser('starts_at', '2025-01-15 09:00 AM');
 */
trait InteractsWithTimezone
{
    /**
     * Get a datetime attribute converted to the user's timezone.
     *
     * @param  string  $attribute  The model attribute name
     * @return Carbon|null
     */
    public function toUserTimezone(string $attribute): ?Carbon
    {
        $value = $this->getAttribute($attribute);

        if ($value === null) {
            return null;
        }

        return app(TimezoneDetector::class)->toUserTimezone($value);
    }

    /**
     * Get a datetime attribute converted to the system timezone.
     * Useful when the attribute was stored in the user's timezone.
     *
     * @param  string  $attribute  The model attribute name
     * @return Carbon|null
     */
    public function toSystemTimezone(string $attribute): ?Carbon
    {
        $value = $this->getAttribute($attribute);

        if ($value === null) {
            return null;
        }

        return app(TimezoneDetector::class)->toSystemTimezone($value);
    }

    /**
     * Get a formatted datetime string in the user's timezone.
     *
     * @param  string  $attribute  The model attribute name
     * @param  string  $format  The date format
     * @return string|null
     */
    public function getDatetimeForUser(string $attribute, string $format = 'M d, Y h:i A'): ?string
    {
        $value = $this->getAttribute($attribute);

        if ($value === null) {
            return null;
        }

        return app(TimezoneDetector::class)->toUserTimezone($value, $format);
    }

    /**
     * Set a datetime attribute from user input, converting from user timezone to system timezone.
     *
     * @param  string  $attribute  The model attribute name
     * @param  string|null  $value  The datetime value in the user's timezone
     * @param  string  $format  The input format
     * @return static
     */
    public function setDatetimeFromUser(string $attribute, ?string $value, string $format = 'Y-m-d H:i:s'): static
    {
        if ($value === null) {
            $this->setAttribute($attribute, null);

            return $this;
        }

        $converted = app(TimezoneDetector::class)->fromUserInput($value, $format);
        $this->setAttribute($attribute, $converted);

        return $this;
    }

    /**
     * Get a "diff for humans" string for a datetime attribute in the user's timezone.
     *
     * @param  string  $attribute  The model attribute name
     * @return string|null
     */
    public function diffForHumansInUserTimezone(string $attribute): ?string
    {
        $value = $this->getAttribute($attribute);

        if ($value === null) {
            return null;
        }

        return app(TimezoneDetector::class)->diffForHumans($value);
    }

    /**
     * Convert a datetime attribute to a specific timezone.
     *
     * @param  string  $attribute  The model attribute name
     * @param  string  $timezone  The target timezone
     * @param  string|null  $format  Optional format
     * @return Carbon|string|null
     */
    public function convertAttributeTimezone(string $attribute, string $timezone, ?string $format = null): Carbon|string|null
    {
        $value = $this->getAttribute($attribute);

        if ($value === null) {
            return null;
        }

        return app(TimezoneDetector::class)->convertTimezone(
            $value,
            app(TimezoneDetector::class)->getSystemTimezone(),
            $timezone,
            $format,
        );
    }
}
