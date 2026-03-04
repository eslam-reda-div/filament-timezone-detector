<?php

namespace EslamRedaDiv\TimezoneDetector;

use EslamRedaDiv\TimezoneDetector\Http\Middleware\DetectUserTimezone;
use Filament\Contracts\Plugin;
use Filament\Panel;

class TimezoneDetectorPlugin implements Plugin
{
    protected bool $autoMiddleware = true;

    /**
     * Create a new plugin instance via the container for fluent usage.
     */
    public static function make(): static
    {
        return app(static::class);
    }

    /**
     * Get the current plugin instance from the Filament panel.
     */
    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    /**
     * Get the unique identifier for this plugin.
     */
    public function getId(): string
    {
        return 'timezone-detector';
    }

    /**
     * Register the plugin with the panel.
     * Adds the timezone detection middleware to the panel.
     */
    public function register(Panel $panel): void
    {
        if ($this->shouldAutoRegisterMiddleware()) {
            $panel->middleware([
                DetectUserTimezone::class,
            ]);
        }
    }

    /**
     * Boot the plugin (called when the panel is actually in use).
     */
    public function boot(Panel $panel): void
    {
        //
    }

    /**
     * Enable or disable automatic middleware registration.
     *
     * When disabled, you must register the DetectUserTimezone middleware yourself.
     *
     * @param  bool  $condition
     * @return static
     */
    public function autoMiddleware(bool $condition = true): static
    {
        $this->autoMiddleware = $condition;

        return $this;
    }

    /**
     * Disable automatic middleware registration.
     *
     * @return static
     */
    public function withoutMiddleware(): static
    {
        return $this->autoMiddleware(false);
    }

    /**
     * Check if middleware should be auto-registered.
     */
    public function shouldAutoRegisterMiddleware(): bool
    {
        return $this->autoMiddleware && config('timezone-detector.auto_middleware', true);
    }
}
