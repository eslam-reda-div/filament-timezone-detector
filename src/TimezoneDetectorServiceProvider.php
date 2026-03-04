<?php

namespace EslamRedaDiv\TimezoneDetector;

use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\Carbon;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class TimezoneDetectorServiceProvider extends PackageServiceProvider
{
    public static string $name = 'timezone-detector';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasAssets();
    }

    public function packageRegistered(): void
    {
        // Register the TimezoneDetector as a singleton
        $this->app->singleton(TimezoneDetector::class, function () {
            return new TimezoneDetector;
        });
    }

    public function packageBooted(): void
    {
        // Register JavaScript asset for timezone detection
        FilamentAsset::register(
            assets: [
                Js::make('timezone-detector', __DIR__ . '/../resources/dist/timezone-detector.js'),
            ],
            package: 'eslam-reda-div/filament-timezone-detector'
        );

        // Register Carbon macros
        if (config('timezone-detector.register_carbon_macros', true)) {
            $this->registerCarbonMacros();
        }

        // Register Filament table column macros
        if (config('timezone-detector.register_column_macros', true)) {
            $this->registerColumnMacros();
        }

        // Register Filament form field macros
        if (config('timezone-detector.register_field_macros', true)) {
            $this->registerFieldMacros();
        }
    }

    /**
     * Register Carbon macros for timezone conversion.
     */
    protected function registerCarbonMacros(): void
    {
        /**
         * Convert the Carbon instance to the user's detected timezone.
         *
         * @return Carbon
         */
        Carbon::macro('toUserTimezone', function (): Carbon {
            /** @var Carbon $this */
            return $this->copy()->setTimezone(app(TimezoneDetector::class)->getUserTimezone());
        });

        /**
         * Convert the Carbon instance to the system/database timezone.
         *
         * @return Carbon
         */
        Carbon::macro('toSystemTimezone', function (): Carbon {
            /** @var Carbon $this */
            return $this->copy()->setTimezone(app(TimezoneDetector::class)->getSystemTimezone());
        });

        /**
         * Format the Carbon instance in the user's timezone.
         *
         * @param  string  $format
         * @return string
         */
        Carbon::macro('formatInUserTimezone', function (string $format = 'Y-m-d H:i:s'): string {
            /** @var Carbon $this */
            return $this->copy()->setTimezone(app(TimezoneDetector::class)->getUserTimezone())->format($format);
        });

        /**
         * Get "diff for humans" in the user's timezone.
         *
         * @return string
         */
        Carbon::macro('diffForHumansInUserTimezone', function (): string {
            /** @var Carbon $this */
            return $this->copy()->setTimezone(app(TimezoneDetector::class)->getUserTimezone())->diffForHumans();
        });
    }

    /**
     * Register macros on Filament table columns.
     */
    protected function registerColumnMacros(): void
    {
        // TextColumn macro: ->toUserTimezone()
        if (class_exists(\Filament\Tables\Columns\TextColumn::class)) {
            \Filament\Tables\Columns\TextColumn::macro('toUserTimezone', function () {
                /** @var \Filament\Tables\Columns\TextColumn $this */
                return $this->timezone(fn() => app(TimezoneDetector::class)->getUserTimezone());
            });
        }

        // TextEntry macro: ->toUserTimezone()
        if (class_exists(\Filament\Infolists\Components\TextEntry::class)) {
            \Filament\Infolists\Components\TextEntry::macro('toUserTimezone', function () {
                /** @var \Filament\Infolists\Components\TextEntry $this */
                return $this->timezone(fn() => app(TimezoneDetector::class)->getUserTimezone());
            });
        }
    }

    /**
     * Register macros on Filament form fields.
     */
    protected function registerFieldMacros(): void
    {
        // DateTimePicker macro: ->toUserTimezone()
        if (class_exists(\Filament\Forms\Components\DateTimePicker::class)) {
            /**
             * Display the DateTimePicker value in the user's timezone.
             * Filament's built-in timezone() method handles both display and storage conversion.
             */
            \Filament\Forms\Components\DateTimePicker::macro('toUserTimezone', function () {
                /** @var \Filament\Forms\Components\DateTimePicker $this */
                return $this->timezone(fn() => app(TimezoneDetector::class)->getUserTimezone());
            });

            /**
             * Alias for toUserTimezone() - makes intent clear for form inputs.
             * Sets the field to interpret user input as being in the user's timezone
             * and convert to system timezone for storage.
             */
            \Filament\Forms\Components\DateTimePicker::macro('fromUserTimezone', function () {
                /** @var \Filament\Forms\Components\DateTimePicker $this */
                return $this->timezone(fn() => app(TimezoneDetector::class)->getUserTimezone());
            });
        }

        // DatePicker macro: ->toUserTimezone()
        if (class_exists(\Filament\Forms\Components\DatePicker::class)) {
            \Filament\Forms\Components\DatePicker::macro('toUserTimezone', function () {
                /** @var \Filament\Forms\Components\DatePicker $this */
                return $this->timezone(fn() => app(TimezoneDetector::class)->getUserTimezone());
            });
        }
    }
}
