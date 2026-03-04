/**
 * Timezone Detector - Filament Plugin
 * Automatically detects user's timezone and sends it to the backend
 * Compatible with Livewire v4 and Filament v5 SPA mode
 * Uses ALL possible approaches to ensure timezone is always sent
 */

(function () {
    'use strict';

    // Get user timezone from storage or browser API
    function getUserTimezone() {
        return sessionStorage.getItem('user_timezone') ||
            localStorage.getItem('user_timezone') ||
            Intl.DateTimeFormat().resolvedOptions().timeZone;
    }

    // Detect and store user's timezone
    function detectAndSetTimezone() {
        try {
            const userTimezone = Intl.DateTimeFormat().resolvedOptions().timeZone;

            if (userTimezone) {
                // Store in multiple places for redundancy
                sessionStorage.setItem('user_timezone', userTimezone);
                localStorage.setItem('user_timezone', userTimezone);

                // Set cookie as fallback (expires in 1 year)
                const expires = new Date(Date.now() + 365 * 24 * 60 * 60 * 1000).toUTCString();
                document.cookie = `user_timezone=${encodeURIComponent(userTimezone)}; path=/; expires=${expires}; SameSite=Lax`;

                // Add/update meta tag for server-side access
                let metaTag = document.querySelector('meta[name="user-timezone"]');
                if (!metaTag) {
                    metaTag = document.createElement('meta');
                    metaTag.name = 'user-timezone';
                    document.head.appendChild(metaTag);
                }
                metaTag.content = userTimezone;

                // Add hidden input to all forms
                document.querySelectorAll('form').forEach(function (form) {
                    if (!form.querySelector('input[name="timezone"]')) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'timezone';
                        input.value = userTimezone;
                        form.appendChild(input);
                    }
                });
            }
        } catch (error) {
            console.error('[TimezoneDetector] Error detecting timezone:', error);
        }
    }

    // Run on page load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', detectAndSetTimezone);
    } else {
        detectAndSetTimezone();
    }

    // Re-run when DOM changes (for dynamically added forms)
    var observerStarted = false;

    function startObserver() {
        if (observerStarted) return;
        var target = document.body || document.documentElement;
        if (!target) return;
        observerStarted = true;

        var observer = new MutationObserver(function (mutations) {
            for (var i = 0; i < mutations.length; i++) {
                var addedNodes = mutations[i].addedNodes;
                for (var j = 0; j < addedNodes.length; j++) {
                    var node = addedNodes[j];
                    if (node.nodeName === 'FORM' || (node.querySelectorAll && node.querySelectorAll('form').length)) {
                        detectAndSetTimezone();
                        return;
                    }
                }
            }
        });
        observer.observe(target, {
            childList: true,
            subtree: true
        });
    }

    if (document.body) {
        startObserver();
    } else {
        document.addEventListener('DOMContentLoaded', startObserver);
    }

    // METHOD 1: Livewire v4 interceptor for Livewire/Filament requests
    // Uses the new interceptRequest API (replaces deprecated Livewire.hook('request'))
    document.addEventListener('livewire:init', function () {
        if (typeof Livewire !== 'undefined') {
            // Livewire v4 interceptRequest API
            if (Livewire.interceptRequest) {
                Livewire.interceptRequest(function (_ref) {
                    var request = _ref.request;
                    var userTimezone = getUserTimezone();

                    if (userTimezone && request && request.options) {
                        request.options.headers = request.options.headers || {};
                        request.options.headers['X-Timezone'] = userTimezone;
                    }
                });
            }
            // Fallback for Livewire v3 backward compatibility
            else if (Livewire.hook) {
                Livewire.hook('request', function (_ref) {
                    var options = _ref.options;
                    var userTimezone = getUserTimezone();

                    if (userTimezone && options.headers) {
                        options.headers['X-Timezone'] = userTimezone;
                    }
                });
            }
        }
    });

    // METHOD 2: Override global fetch to add timezone header to all fetch requests
    var originalFetch = window.fetch;
    window.fetch = function (url, options) {
        options = options || {};
        var userTimezone = getUserTimezone();

        if (userTimezone) {
            options.headers = options.headers || {};

            // Handle Headers object
            if (options.headers instanceof Headers) {
                if (!options.headers.has('X-Timezone')) {
                    options.headers.set('X-Timezone', userTimezone);
                }
            } else {
                // Handle plain object
                if (!options.headers['X-Timezone']) {
                    options.headers['X-Timezone'] = userTimezone;
                }
            }
        }

        return originalFetch.call(this, url, options);
    };

    // METHOD 3: Override XMLHttpRequest to add timezone header to AJAX requests
    var originalXHROpen = XMLHttpRequest.prototype.open;
    var originalXHRSend = XMLHttpRequest.prototype.send;

    XMLHttpRequest.prototype.open = function (method, url) {
        this._timezoneHeaderSet = false;
        return originalXHROpen.apply(this, arguments);
    };

    XMLHttpRequest.prototype.send = function (body) {
        if (!this._timezoneHeaderSet) {
            var userTimezone = getUserTimezone();
            if (userTimezone) {
                try {
                    this.setRequestHeader('X-Timezone', userTimezone);
                } catch (e) {
                    // Header might already be set or request might be in wrong state
                }
            }
            this._timezoneHeaderSet = true;
        }
        return originalXHRSend.apply(this, arguments);
    };

    // METHOD 4: Axios interceptor (if Axios is available)
    if (typeof axios !== 'undefined') {
        axios.interceptors.request.use(function (config) {
            var userTimezone = getUserTimezone();
            if (userTimezone) {
                config.headers = config.headers || {};
                config.headers['X-Timezone'] = userTimezone;
            }
            return config;
        });
    }

    // METHOD 5: jQuery AJAX prefilter (if jQuery is available)
    var jq = (typeof jQuery !== 'undefined') ? jQuery : ((typeof $ !== 'undefined') ? $ : null);
    if (jq && jq.ajaxPrefilter) {
        jq.ajaxPrefilter(function (options, originalOptions, jqXHR) {
            var userTimezone = getUserTimezone();
            if (userTimezone) {
                jqXHR.setRequestHeader('X-Timezone', userTimezone);
            }
        });
    }

    // METHOD 6: Alpine.js / Livewire navigate event (for SPA navigation)
    document.addEventListener('livewire:navigated', function () {
        detectAndSetTimezone();
    });

    document.addEventListener('livewire:navigate', function () {
        detectAndSetTimezone();
    });

    // METHOD 7: Override navigator.sendBeacon to include timezone
    var originalSendBeacon = navigator.sendBeacon;
    if (originalSendBeacon) {
        navigator.sendBeacon = function (url, data) {
            var userTimezone = getUserTimezone();
            if (userTimezone) {
                var separator = url.includes('?') ? '&' : '?';
                url = url + separator + 'timezone=' + encodeURIComponent(userTimezone);
            }
            return originalSendBeacon.call(this, url, data);
        };
    }

    // METHOD 8: Add timezone to all links with data attributes (for Livewire wire:navigate)
    document.addEventListener('click', function (e) {
        var link = e.target.closest('a[wire\\:navigate], a[x-navigate]');
        if (link) {
            var userTimezone = getUserTimezone();
            if (userTimezone) {
                var url = new URL(link.href, window.location.origin);
                if (!url.searchParams.has('timezone')) {
                    url.searchParams.set('timezone', userTimezone);
                    link.href = url.toString();
                }
            }
        }
    }, true);

    // METHOD 9: Broadcast channel for cross-tab sync
    try {
        var bc = new BroadcastChannel('timezone_sync');
        bc.onmessage = function (event) {
            if (event.data.timezone) {
                sessionStorage.setItem('user_timezone', event.data.timezone);
                localStorage.setItem('user_timezone', event.data.timezone);
            }
        };
        // Broadcast current timezone
        var tz = getUserTimezone();
        if (tz) {
            bc.postMessage({
                timezone: tz
            });
        }
    } catch (e) {
        // BroadcastChannel not supported
    }

    // METHOD 10: Periodic check to ensure timezone is set
    setInterval(function () {
        if (!sessionStorage.getItem('user_timezone')) {
            detectAndSetTimezone();
        }
    }, 5000);

})();