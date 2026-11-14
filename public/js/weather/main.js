/*
 * Weather module: GPS location management + dashboard rendering.
 *
 * Location source: the browser Geolocation API (GPS coordinates).
 * Permission states (granted / denied / unavailable / timeout / unsupported)
 * each get their own friendly message and a way to retry.
 * Weather data comes from Open-Meteo via public/js/weather/weather-api.js.
 *
 * Exposes nothing globally; initialises itself on DOMContentLoaded.
 */
(function () {
    "use strict";

    var COORDS_KEY = "optibuild.weather.coords";
    var COORDS_TTL = 30 * 60 * 1000; // reuse the last GPS fix for 30 minutes
    var FORECAST_KEY = "optibuild.weather.forecast";
    var FORECAST_TTL = 10 * 60 * 1000; // cached weather is re-fetched after 10 minutes
    var LOCATION_KEY = "optibuild.weather.location";
    var GEO_OPTIONS = {
        enableHighAccuracy: true,
        timeout: 12000,
        maximumAge: 5 * 60 * 1000,
    };

    var LOCATION_STATES = {
        detecting: {
            title: "Detecting your location…",
            message:
                "Allow location access in your browser so we can show the weather around you.",
            icon: null,
            retry: null,
        },
        prompt: {
            title: "Where are you?",
            message:
                "Allow location access in your browser so we can show the weather around you.",
            icon: "location_on",
            retry: "Enable Location",
        },
        denied: {
            title: "Location access is disabled",
            message:
                'Your browser is blocking location for this site. Click the padlock or tune icon in the address bar, set "Location" to Allow, then click Enable Location below.',
            icon: "location_off",
            retry: "Enable Location",
        },
        unavailable: {
            title: "Location unavailable",
            message:
                "We couldn't determine your device's location. Make sure location services are turned on, then try again.",
            icon: "location_searching",
            retry: "Try Again",
        },
        timeout: {
            title: "Location request timed out",
            message:
                "It took too long to get your location. Moving to an open area often helps. Please try again.",
            icon: "schedule",
            retry: "Try Again",
        },
        unsupported: {
            title: "Geolocation isn't supported",
            message:
                "Your browser doesn't support location detection. Try a modern browser such as Chrome, Edge or Firefox.",
            icon: "location_off",
            retry: null,
        },
    };

    var PANELS = {
        location: "weather-location-state",
        error: "weather-error-state",
        skeleton: "weather-skeleton",
        dashboard: "weather-dashboard",
    };

    var state = {
        coords: null,
        locationName: null,
        inFlight: false, // guard against duplicate GPS / API requests
    };

    function init() {
        bindActions();

        if (!("geolocation" in navigator)) {
            showPanel("location", "unsupported");
            return;
        }

        var cached = readCachedCoords();
        if (cached) {
            // Permission was granted recently; refresh weather without
            // prompting for GPS again.
            loadWeather(cached, { skeleton: true });
            return;
        }

        permissionState().then(function (permission) {
            if (permission === "denied") {
                showPanel("location", "denied");
                return;
            }
            detectLocation();
        });
    }

    /* ------------------------------------------------------------------ */
    /* Location                                                            */
    /* ------------------------------------------------------------------ */

    function permissionState() {
        if (!navigator.permissions || !navigator.permissions.query) {
            return Promise.resolve("prompt");
        }
        return navigator.permissions
            .query({ name: "geolocation" })
            .then(function (status) {
                watchPermission(status);
                return status.state;
            })
            .catch(function () {
                return "prompt";
            });
    }

    // When the user flips the site permission from blocked to allowed in the
    // browser settings, pick up the change without a page reload.
    function watchPermission(status) {
        if (!status || typeof status.addEventListener !== "function") {
            return;
        }
        status.addEventListener("change", function () {
            if (status.state === "granted" && !state.coords) {
                detectLocation();
            }
        });
    }

    function getPosition() {
        return new Promise(function (resolve, reject) {
            if (!("geolocation" in navigator)) {
                reject("unsupported");
                return;
            }
            navigator.geolocation.getCurrentPosition(
                function (position) {
                    resolve({
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                    });
                },
                function (error) {
                    if (error.code === error.PERMISSION_DENIED) {
                        reject("denied");
                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                        reject("unavailable");
                    } else if (error.code === error.TIMEOUT) {
                        reject("timeout");
                    } else {
                        reject("unavailable");
                    }
                },
                GEO_OPTIONS,
            );
        });
    }

    function detectLocation() {
        if (state.inFlight) {
            return;
        }
        state.inFlight = true;
        setRetryButtonLoading(true);
        showPanel("location", "detecting");

        getPosition()
            .then(function (coords) {
                state.inFlight = false;
                setRetryButtonLoading(false);
                cacheCoords(coords);
                loadWeather(coords, { skeleton: true, force: true });
            })
            .catch(function (kind) {
                state.inFlight = false;
                setRetryButtonLoading(false);
                showPanel("location", kind);
            });
    }

    function refreshLocation() {
        clearCachedCoords();
        clearCachedLocationName();
        state.coords = null;
        state.locationName = null;
        detectLocation();
    }

    function refreshWeather() {
        if (state.coords) {
            loadWeather(state.coords, { skeleton: true, force: true });
        } else {
            refreshLocation();
        }
    }

    /* ------------------------------------------------------------------ */
    /* Weather loading                                                     */
    /* ------------------------------------------------------------------ */

    function loadWeather(coords, options) {
        options = options || {};
        if (state.inFlight) {
            return;
        }
        state.coords = coords;
        state.locationName = readCachedLocationName(coords);

        // Serve a recent forecast from cache so revisits don't re-hit the
        // (possibly flaky) weather providers. "force" bypasses the cache.
        if (!options.force) {
            var cached = readCachedForecast(coords);
            if (cached) {
                render(cached);
                // The place name may be missing (expired cache or a previous
                // geocode failure): resolve it in the background and refresh
                // the display once it arrives.
                if (!state.locationName) {
                    WeatherApi.fetchLocationName(coords.latitude, coords.longitude)
                        .then(function (name) {
                            if (name) {
                                state.locationName = name;
                                cacheLocationName(coords, name);
                                renderLocation();
                            }
                        });
                }
                return;
            }
        }

        state.inFlight = true;
        setRefreshing(true);

        if (options.skeleton) {
            showPanel("skeleton");
        }

        var forecast = WeatherApi.fetchForecast(
            coords.latitude,
            coords.longitude,
        );
        var locationName = WeatherApi.fetchLocationName(
            coords.latitude,
            coords.longitude,
        );

        Promise.all([forecast, locationName])
            .then(function (results) {
                state.inFlight = false;
                setRefreshing(false);
                state.locationName = results[1];
                cacheLocationName(coords, results[1]);
                cacheForecast(coords, results[0]);
                render(results[0]);
            })
            .catch(function () {
                state.inFlight = false;
                setRefreshing(false);
                showPanel("error");
            });
    }

    /* ------------------------------------------------------------------ */
    /* Rendering                                                           */
    /* ------------------------------------------------------------------ */

    function render(data) {
        renderLocation();
        renderCurrent(data);
        renderHourly(data);
        renderDaily(data);
        setText("weather-updated", formatClock(new Date()));
        showPanel("dashboard");
    }

    function renderLocation() {
        var primary =
            state.locationName && state.locationName.primary
                ? state.locationName.primary
                : formatCoords(state.coords);
        var secondary =
            state.locationName && state.locationName.secondary
                ? state.locationName.secondary
                : "Detected via GPS";

        document.querySelectorAll(".js-loc-primary").forEach(function (node) {
            node.textContent = primary;
        });
        document.querySelectorAll(".js-loc-secondary").forEach(function (node) {
            node.textContent = secondary;
        });
    }

    function renderCurrent(data) {
        var current = data.current;
        var today = data.daily[0];
        var weather = WeatherApi.describeWeatherCode(
            current.weatherCode,
            current.isDay,
        );

        setText("weather-temp", Math.round(current.temperature) + "°");
        setText("weather-condition", weather.label);
        setText(
            "weather-feels",
            "Feels like " + Math.round(current.apparent) + "°",
        );
        setIcon("weather-condition-icon", weather.icon, weather.label);
        setText("weather-min", Math.round(today.tempMin) + "°");
        setText("weather-max", Math.round(today.tempMax) + "°");
        setText("weather-humidity", Math.round(current.humidity) + "%");
        setText("weather-wind", formatNumber(current.windSpeed, 1) + " km/h");
        setText(
            "weather-wind-dir",
            WeatherApi.compassDirection(current.windDirection) +
                " · " +
                Math.round(current.windDirection) +
                "°",
        );
        setText("weather-visibility", formatVisibility(current.visibility));
        setText("weather-pressure", Math.round(current.pressure) + " hPa");
        setText(
            "weather-uv",
            current.uvIndex == null
                ? "—"
                : formatNumber(current.uvIndex, 1) +
                      " · " +
                      uvLabel(current.uvIndex),
        );
        setText("weather-sunrise", formatTime(today.sunrise));
        setText("weather-sunset", formatTime(today.sunset));
        setText("weather-sunrise-tile", formatTime(today.sunrise));
        setText("weather-sunset-tile", formatTime(today.sunset));
    }

    function renderHourly(data) {
        var wrap = document.getElementById("weather-hourly");
        if (!wrap) return;

        wrap.innerHTML = "";
        data.hourly.forEach(function (entry, index) {
            var weather = WeatherApi.describeWeatherCode(
                entry.weatherCode,
                index === 0 ? data.current.isDay : true,
            );
            var label = index === 0 ? "Now" : formatTime(entry.time);
            var precip =
                entry.precipProbability == null
                    ? null
                    : Math.round(entry.precipProbability);

            var item = document.createElement("div");
            item.className =
                "snap-start shrink-0 w-[72px] sm:w-[84px] flex flex-col items-center gap-1 rounded px-2 py-3 " +
                (index === 0
                    ? "bg-primary-tint ring-1 ring-primary-light/40"
                    : "bg-bg-app");
            item.title = weather.label;

            var time = document.createElement("span");
            time.className = "font-caption text-caption text-text-muted";
            time.textContent = label;

            var icon = document.createElement("span");
            icon.className =
                "material-symbols-outlined text-[24px] text-primary-light";
            icon.textContent = weather.icon;

            var temp = document.createElement("span");
            temp.className =
                "font-label-md text-label-md font-bold text-text-primary";
            temp.textContent =
                entry.temperature == null
                    ? "—"
                    : Math.round(entry.temperature) + "°";

            var chance = document.createElement("span");
            chance.className =
                "flex items-center gap-0.5 font-caption text-caption text-sky-600";
            chance.innerHTML =
                '<span class="material-symbols-outlined text-[12px]">water_drop</span>';
            chance.appendChild(
                document.createTextNode(precip == null ? "—" : precip + "%"),
            );

            item.appendChild(time);
            item.appendChild(icon);
            item.appendChild(temp);
            item.appendChild(chance);
            wrap.appendChild(item);
        });
    }

    function renderDaily(data) {
        var wrap = document.getElementById("weather-daily");
        if (!wrap) return;

        wrap.innerHTML = "";

        var weekMin = Infinity;
        var weekMax = -Infinity;
        data.daily.forEach(function (entry) {
            if (entry.tempMin != null)
                weekMin = Math.min(weekMin, entry.tempMin);
            if (entry.tempMax != null)
                weekMax = Math.max(weekMax, entry.tempMax);
        });
        var span = weekMax - weekMin;
        if (span <= 0) span = 1;

        data.daily.forEach(function (entry, index) {
            var weather = WeatherApi.describeWeatherCode(
                entry.weatherCode,
                true,
            );
            var left = ((entry.tempMin - weekMin) / span) * 100;
            var width = ((entry.tempMax - entry.tempMin) / span) * 100;
            var precip =
                entry.precipProbability == null
                    ? null
                    : Math.round(entry.precipProbability);

            var row = document.createElement("div");
            row.className = "flex items-center gap-3 py-3.5";

            var day = document.createElement("div");
            day.className = "flex flex-col w-16 sm:w-24 shrink-0";
            var dayName = document.createElement("span");
            dayName.className =
                "font-label-md text-label-md font-bold text-text-primary";
            dayName.textContent = index === 0 ? "Today" : formatDay(entry.date);
            var dayDate = document.createElement("span");
            dayDate.className = "font-caption text-caption text-text-muted";
            dayDate.textContent = formatDate(entry.date);
            day.appendChild(dayName);
            day.appendChild(dayDate);

            var icon = document.createElement("span");
            icon.className =
                "material-symbols-outlined text-[24px] text-primary-light shrink-0";
            icon.textContent = weather.icon;

            var condition = document.createElement("span");
            condition.className =
                "hidden sm:block font-body-md text-body-md text-text-secondary truncate flex-1";
            condition.textContent = weather.label;

            var range = document.createElement("div");
            range.className = "ml-auto flex items-center gap-2 shrink-0";
            var min = document.createElement("span");
            min.className = "font-caption text-caption text-text-muted";
            min.textContent =
                entry.tempMin == null ? "—" : Math.round(entry.tempMin) + "°";
            var bar = document.createElement("div");
            bar.className =
                "relative h-1.5 w-14 sm:w-24 rounded-full bg-surface-container overflow-hidden";
            var fill = document.createElement("div");
            fill.className =
                "absolute top-0 bottom-0 rounded-full bg-gradient-to-r from-sky-300 to-amber-400";
            fill.style.left = left.toFixed(1) + "%";
            fill.style.right = Math.max(0, 100 - left - width).toFixed(1) + "%";
            bar.appendChild(fill);
            var max = document.createElement("span");
            max.className =
                "font-label-md text-label-md font-bold text-text-primary";
            max.textContent =
                entry.tempMax == null ? "—" : Math.round(entry.tempMax) + "°";
            range.appendChild(min);
            range.appendChild(bar);
            range.appendChild(max);

            var chance = document.createElement("span");
            chance.className =
                "hidden md:flex items-center gap-0.5 font-caption text-caption text-sky-600 w-12 justify-end shrink-0";
            chance.innerHTML =
                '<span class="material-symbols-outlined text-[12px]">water_drop</span>';
            chance.appendChild(
                document.createTextNode(precip == null ? "—" : precip + "%"),
            );

            row.appendChild(day);
            row.appendChild(icon);
            row.appendChild(condition);
            row.appendChild(chance);
            row.appendChild(range);
            wrap.appendChild(row);
        });
    }

    /* ------------------------------------------------------------------ */
    /* Panels and state                                                    */
    /* ------------------------------------------------------------------ */

    function showPanel(key, locationState) {
        Object.keys(PANELS).forEach(function (panelKey) {
            var node = document.getElementById(PANELS[panelKey]);
            if (node) {
                node.classList.toggle("hidden", panelKey !== key);
            }
        });
        if (key === "location") {
            applyLocationState(locationState || "detecting");
        }
    }

    function applyLocationState(kind) {
        var config = LOCATION_STATES[kind] || LOCATION_STATES.detecting;
        var spinner = document.getElementById("weather-location-spinner");
        var icon = document.getElementById("weather-location-icon");
        var retryWrap = document.getElementById("weather-btn-retry-wrap");
        var refreshWrap = document.getElementById(
            "weather-btn-refresh-location-wrap",
        );

        setText("weather-location-title", config.title);
        setText("weather-location-message", config.message);

        var loading = kind === "detecting";
        if (spinner) spinner.classList.toggle("hidden", !loading);
        if (icon) {
            icon.classList.toggle("hidden", loading);
            if (!loading) {
                icon.textContent = config.icon;
            }
        }

        if (retryWrap) {
            retryWrap.classList.toggle("hidden", !config.retry);
            var label = document.getElementById("weather-btn-retry-label");
            if (config.retry && label) {
                label.textContent = config.retry;
            }
        }
        if (refreshWrap) {
            refreshWrap.classList.toggle(
                "hidden",
                loading || kind === "unsupported",
            );
        }
    }

    function setRetryButtonLoading(loading) {
        var button = document.getElementById("weather-btn-retry-location");
        if (!button) return;
        var icon = button.querySelector(".material-symbols-outlined");
        button.classList.toggle("pointer-events-none", loading);
        button.classList.toggle("opacity-70", loading);
        if (icon) {
            icon.classList.toggle("animate-spin", loading);
            if (loading) {
                icon.textContent = "progress_activity";
            } else {
                icon.textContent = "location_on";
            }
        }
    }

    function setRefreshing(loading) {
        document
            .querySelectorAll(
                '[data-action="refresh-weather"] .material-symbols-outlined',
            )
            .forEach(function (icon) {
                icon.classList.toggle("animate-spin", loading);
            });
    }

    /* ------------------------------------------------------------------ */
    /* Cached coordinates                                                  */
    /* ------------------------------------------------------------------ */

    function readCachedCoords() {
        try {
            var raw = sessionStorage.getItem(COORDS_KEY);
            if (!raw) return null;
            var cached = JSON.parse(raw);
            if (
                !cached ||
                typeof cached.latitude !== "number" ||
                !cached.savedAt
            ) {
                return null;
            }
            if (Date.now() - cached.savedAt > COORDS_TTL) {
                sessionStorage.removeItem(COORDS_KEY);
                return null;
            }
            return { latitude: cached.latitude, longitude: cached.longitude };
        } catch (error) {
            return null;
        }
    }

    function cacheCoords(coords) {
        try {
            sessionStorage.setItem(
                COORDS_KEY,
                JSON.stringify({
                    latitude: coords.latitude,
                    longitude: coords.longitude,
                    savedAt: Date.now(),
                }),
            );
        } catch (error) {}
    }

    function clearCachedCoords() {
        try {
            sessionStorage.removeItem(COORDS_KEY);
        } catch (error) {}
    }

    function clearCachedLocationName() {
        try {
            sessionStorage.removeItem(LOCATION_KEY);
        } catch (error) {}
    }

    // Matches when the cached forecast was fetched within ~1 km of the
    // given coordinates.
    function readCachedForecast(coords) {
        try {
            var raw = sessionStorage.getItem(FORECAST_KEY);
            if (!raw) return null;
            var cached = JSON.parse(raw);
            if (
                !cached ||
                !cached.savedAt ||
                typeof cached.latitude !== "number" ||
                typeof cached.longitude !== "number" ||
                !cached.data
            ) {
                return null;
            }
            if (Date.now() - cached.savedAt > FORECAST_TTL) {
                sessionStorage.removeItem(FORECAST_KEY);
                return null;
            }
            if (
                Math.abs(cached.latitude - coords.latitude) > 0.01 ||
                Math.abs(cached.longitude - coords.longitude) > 0.01
            ) {
                return null;
            }
            return cached.data;
        } catch (error) {
            return null;
        }
    }

    function cacheForecast(coords, data) {
        try {
            sessionStorage.setItem(
                FORECAST_KEY,
                JSON.stringify({
                    latitude: coords.latitude,
                    longitude: coords.longitude,
                    savedAt: Date.now(),
                    data: data,
                }),
            );
        } catch (error) {}
    }

    function readCachedLocationName(coords) {
        try {
            var raw = sessionStorage.getItem(LOCATION_KEY);
            if (!raw) return null;
            var cached = JSON.parse(raw);
            if (!cached || !cached.savedAt || !cached.primary) return null;
            if (Date.now() - cached.savedAt > COORDS_TTL) {
                sessionStorage.removeItem(LOCATION_KEY);
                return null;
            }
            if (
                Math.abs(cached.latitude - coords.latitude) > 0.01 ||
                Math.abs(cached.longitude - coords.longitude) > 0.01
            ) {
                return null;
            }
            return { primary: cached.primary, secondary: cached.secondary || "" };
        } catch (error) {
            return null;
        }
    }

    function cacheLocationName(coords, name) {
        if (!name) return; // never cache a failed lookup
        try {
            sessionStorage.setItem(
                LOCATION_KEY,
                JSON.stringify({
                    latitude: coords.latitude,
                    longitude: coords.longitude,
                    savedAt: Date.now(),
                    primary: name.primary,
                    secondary: name.secondary,
                }),
            );
        } catch (error) {}
    }

    /* ------------------------------------------------------------------ */
    /* Formatting helpers                                                  */
    /* ------------------------------------------------------------------ */

    function formatCoords(coords) {
        if (!coords) return "Unknown location";
        var lat =
            Math.abs(coords.latitude).toFixed(2) +
            "° " +
            (coords.latitude >= 0 ? "N" : "S");
        var lon =
            Math.abs(coords.longitude).toFixed(2) +
            "° " +
            (coords.longitude >= 0 ? "E" : "W");
        return lat + ", " + lon;
    }

    function formatNumber(value, decimals) {
        return value == null || isNaN(value)
            ? "—"
            : Number(value).toFixed(decimals).replace(/\.0$/, "");
    }

    function formatVisibility(meters) {
        if (meters == null) return "—";
        return meters >= 1000
            ? formatNumber(meters / 1000, 1) + " km"
            : Math.round(meters) + " m";
    }

    function uvLabel(value) {
        if (value == null) return "";
        if (value < 3) return "Low";
        if (value < 6) return "Moderate";
        if (value < 8) return "High";
        if (value < 11) return "Very High";
        return "Extreme";
    }

    // "2026-11-14T15:00" -> "3 PM"
    function formatTime(iso) {
        var hour = parseInt(String(iso || "").slice(11, 13), 10);
        if (isNaN(hour)) return "—";
        var suffix = hour < 12 ? "AM" : "PM";
        var display = hour % 12 === 0 ? 12 : hour % 12;
        return display + " " + suffix;
    }

    function formatDay(isoDate) {
        var date = new Date(String(isoDate) + "T00:00:00");
        if (isNaN(date.getTime())) return "—";
        return date.toLocaleDateString("en-PH", { weekday: "short" });
    }

    function formatDate(isoDate) {
        var date = new Date(String(isoDate) + "T00:00:00");
        if (isNaN(date.getTime())) return "";
        return date.toLocaleDateString("en-PH", {
            month: "short",
            day: "numeric",
        });
    }

    function formatClock(date) {
        return date.toLocaleTimeString("en-PH", {
            hour: "numeric",
            minute: "2-digit",
        });
    }

    /* ------------------------------------------------------------------ */
    /* DOM helpers and wiring                                              */
    /* ------------------------------------------------------------------ */

    function setText(id, value) {
        var node = document.getElementById(id);
        if (node) node.textContent = value;
    }

    function setIcon(id, name, title) {
        var node = document.getElementById(id);
        if (!node) return;
        node.textContent = name;
        var wrap = document.getElementById("weather-condition-icon-wrap");
        if (wrap) wrap.title = title;
    }

    function bindActions() {
        document.querySelectorAll("[data-action]").forEach(function (node) {
            node.addEventListener("click", function () {
                var action = node.getAttribute("data-action");
                if (
                    action === "enable-location" ||
                    action === "refresh-location"
                ) {
                    refreshLocation();
                } else if (
                    action === "retry-weather" ||
                    action === "refresh-weather"
                ) {
                    refreshWeather();
                }
            });
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }
})();
