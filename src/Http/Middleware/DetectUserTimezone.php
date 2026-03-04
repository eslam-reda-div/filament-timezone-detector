<?php

namespace EslamRedaDiv\TimezoneDetector\Http\Middleware;

use Closure;
use DateTimeZone;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DetectUserTimezone
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $headerName = config('timezone-detector.header_name', 'X-Timezone');
        $cookieName = config('timezone-detector.cookie_name', 'user_timezone');
        $queryParam = config('timezone-detector.query_param', 'timezone');
        $sessionKey = config('timezone-detector.session_key', 'user_timezone');

        // Priority 1: Check for X-Timezone header (sent by Livewire/AJAX requests)
        if ($request->hasHeader($headerName)) {
            $timezone = $request->header($headerName);
            if ($this->isValidTimezone($timezone)) {
                session([$sessionKey => $timezone]);
            }
        }
        // Priority 2: Check for timezone in query string or POST data
        elseif ($timezone = $request->input($queryParam) ?? $request->query($queryParam)) {
            if ($this->isValidTimezone($timezone)) {
                session([$sessionKey => $timezone]);
            }
        }
        // Priority 3: Check for timezone cookie (set by JavaScript)
        elseif ($timezone = $request->cookie($cookieName)) {
            if ($this->isValidTimezone($timezone)) {
                session([$sessionKey => $timezone]);
            }
        }

        // If no timezone in session, set default fallback
        if (!session()->has($sessionKey)) {
            $fallback = config('timezone-detector.fallback_timezone', config('app.timezone', 'UTC'));
            session([$sessionKey => $fallback]);
        }

        return $next($request);
    }

    /**
     * Validate that a timezone string is a valid IANA timezone identifier.
     */
    private function isValidTimezone(?string $timezone): bool
    {
        if (empty($timezone)) {
            return false;
        }

        try {
            new DateTimeZone($timezone);

            return true;
        } catch (Exception) {
            return false;
        }
    }
}
