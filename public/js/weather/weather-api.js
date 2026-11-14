/*
 * Weather API service for the OptiBuild Weather module.
 *
 * Primary provider: Open-Meteo (https://open-meteo.com) — free, no API key.
 *   - Forecast API for current conditions, hourly and 7-day forecasts.
 * Fallback provider: MET Norway / Yr (https://api.met.no) — free, no API key.
 *   Used automatically when Open-Meteo is unreachable (some networks block it).
 * Reverse geocoding: BigDataCloud free client-side endpoint (no key required).
 *   Open-Meteo's Geocoding API only supports forward (name-based) search,
 *   so it cannot convert GPS coordinates into a place name.
 *
 * Both providers are normalised into the same internal shape, so the UI never
 * needs to know which provider answered. Exposes window.WeatherApi — loaded as
 * a plain script before weather/main.js.
 */
(function () {
    "use strict";

    var FORECAST_URL = "https://api.open-meteo.com/v1/forecast";
    var MET_URL = "https://api.met.no/weatherapi/locationforecast/2.0/compact";
    var MET_SUN_URL = "https://api.met.no/weatherapi/sunrise/3.0/sun";
    var REVERSE_GEOCODE_URL = "https://api.bigdatacloud.net/data/reverse-geocode-client";
    var NOMINATIM_URL = "https://nominatim.openstreetmap.org/reverse";
    var REQUEST_TIMEOUT = 8000;

    // Open-Meteo WMO weather interpretation codes (WW) mapped to a readable
    // label and a Material Symbols icon. "night" is used after sunset.
    var WEATHER_CODES = {
        0: { label: "Clear Sky", icon: "clear_day", night: "clear_night" },
        1: { label: "Mainly Clear", icon: "partly_cloudy_day", night: "partly_cloudy_night" },
        2: { label: "Partly Cloudy", icon: "partly_cloudy_day", night: "partly_cloudy_night" },
        3: { label: "Overcast", icon: "cloudy", night: "cloudy" },
        45: { label: "Fog", icon: "foggy" },
        48: { label: "Freezing Fog", icon: "foggy" },
        51: { label: "Light Drizzle", icon: "rainy" },
        53: { label: "Drizzle", icon: "rainy" },
        55: { label: "Heavy Drizzle", icon: "rainy" },
        56: { label: "Freezing Drizzle", icon: "rainy" },
        57: { label: "Heavy Freezing Drizzle", icon: "rainy" },
        61: { label: "Light Rain", icon: "rainy" },
        63: { label: "Rain", icon: "rainy" },
        65: { label: "Heavy Rain", icon: "rainy" },
        66: { label: "Freezing Rain", icon: "rainy" },
        67: { label: "Heavy Freezing Rain", icon: "rainy" },
        71: { label: "Light Snow", icon: "snowing" },
        73: { label: "Snow", icon: "snowing" },
        75: { label: "Heavy Snow", icon: "snowing" },
        77: { label: "Snow Grains", icon: "snowing" },
        80: { label: "Light Showers", icon: "rainy" },
        81: { label: "Showers", icon: "rainy" },
        82: { label: "Heavy Showers", icon: "rainy" },
        85: { label: "Snow Showers", icon: "snowing" },
        86: { label: "Heavy Snow Showers", icon: "snowing" },
        95: { label: "Thunderstorm", icon: "thunderstorm" },
        96: { label: "Storm with Hail", icon: "thunderstorm" },
        99: { label: "Heavy Storm with Hail", icon: "thunderstorm" },
    };

    // MET Norway symbol codes mapped onto the same WMO numbers above.
    var MET_SYMBOLS = {
        clearsky: 0,
        fair: 1,
        partlycloudy: 2,
        cloudy: 3,
        fog: 45,
        lightrain: 61,
        rain: 63,
        heavyrain: 65,
        lightsleet: 66,
        sleet: 66,
        heavysleet: 67,
        lightsnow: 71,
        snow: 73,
        heavysnow: 75,
        lightrainshowers: 80,
        rainshowers: 81,
        heavyrainshowers: 82,
        lightsleetshowers: 66,
        sleetshowers: 66,
        heavysleetshowers: 67,
        lightsnowshowers: 85,
        snowshowers: 85,
        heavysnowshowers: 86,
        lightrainandthunder: 61,
        rainandthunder: 63,
        heavyrainandthunder: 65,
        lightrainshowersandthunder: 80,
        rainshowersandthunder: 81,
        heavyrainshowersandthunder: 82,
        lightsleetandthunder: 66,
        sleetandthunder: 66,
        heavysleetandthunder: 67,
        lightsnowandthunder: 85,
        snowandthunder: 85,
        heavysnowandthunder: 86,
    };

    /* ------------------------------------------------------------------ */
    /* Public helpers                                                      */
    /* ------------------------------------------------------------------ */

    function describeWeatherCode(code, isDay) {
        var entry = WEATHER_CODES[code];
        if (!entry) {
            return { label: "Unknown", icon: "help" };
        }
        if (!isDay && entry.night) {
            return { label: entry.label, icon: entry.night };
        }
        return { label: entry.label, icon: entry.icon };
    }

    function compassDirection(degrees) {
        var points = [
            "N", "NNE", "NE", "ENE", "E", "ESE", "SE", "SSE",
            "S", "SSW", "SW", "WSW", "W", "WNW", "NW", "NNW",
        ];
        var index = Math.round((degrees % 360) / 22.5) % 16;
        return points[index];
    }

    /**
     * Try each weather provider in order; resolve with the first success.
     * Falls back to MET Norway when Open-Meteo is unreachable or errors.
     */
    function fetchForecast(latitude, longitude) {
        return fetchOpenMeteo(latitude, longitude).catch(function () {
            return fetchMetNorway(latitude, longitude);
        });
    }

    /**
     * Reverse geocode GPS coordinates into a readable place name.
     * Tries BigDataCloud first, then OpenStreetMap Nominatim.
     * Resolves null when both are unreachable, so callers can fall back
     * to displaying raw coordinates.
     */
    function fetchLocationName(latitude, longitude) {
        return fetchBigDataCloudLocation(latitude, longitude).then(function (name) {
            if (name) {
                return name;
            }
            return fetchNominatimLocation(latitude, longitude);
        });
    }

    function fetchBigDataCloudLocation(latitude, longitude) {
        var url =
            REVERSE_GEOCODE_URL +
            "?latitude=" +
            encodeURIComponent(latitude) +
            "&longitude=" +
            encodeURIComponent(longitude) +
            "&localityLanguage=en";

        return fetchJson(url)
            .then(function (data) {
                var primary = data.city || data.locality || data.principalSubdivision || "";
                var parts = [data.principalSubdivision, data.countryName].filter(
                    function (part, index, all) {
                        return part && all.indexOf(part) === index;
                    },
                );
                var secondary = parts.join(", ");

                if (!primary && !secondary) {
                    return null;
                }
                if (!primary) {
                    primary = secondary;
                    secondary = "";
                } else {
                    secondary = parts
                        .filter(function (part) {
                            return part !== primary;
                        })
                        .join(", ");
                }

                return { primary: primary, secondary: secondary };
            })
            .catch(function () {
                return null;
            });
    }

    function fetchNominatimLocation(latitude, longitude) {
        var url =
            NOMINATIM_URL +
            "?format=jsonv2&zoom=10&accept-language=en" +
            "&lat=" +
            encodeURIComponent(latitude) +
            "&lon=" +
            encodeURIComponent(longitude);

        return fetchJson(url)
            .then(function (data) {
                var address = data && data.address ? data.address : {};
                var primary =
                    address.city ||
                    address.town ||
                    address.village ||
                    address.municipality ||
                    address.county ||
                    "";
                var parts = [address.state, address.country].filter(function (part, index, all) {
                    return part && all.indexOf(part) === index;
                });
                var secondary = parts.join(", ");

                if (!primary && !secondary) {
                    return null;
                }
                if (!primary) {
                    primary = secondary;
                    secondary = "";
                }

                return { primary: primary, secondary: secondary };
            })
            .catch(function () {
                return null;
            });
    }

    /* ------------------------------------------------------------------ */
    /* Provider 1: Open-Meteo                                              */
    /* ------------------------------------------------------------------ */

    function fetchOpenMeteo(latitude, longitude) {
        var params = new URLSearchParams({
            latitude: latitude,
            longitude: longitude,
            current: [
                "temperature_2m",
                "relative_humidity_2m",
                "apparent_temperature",
                "is_day",
                "weather_code",
                "pressure_msl",
                "wind_speed_10m",
                "wind_direction_10m",
            ].join(","),
            hourly: [
                "temperature_2m",
                "weather_code",
                "precipitation_probability",
                "visibility",
                "uv_index",
            ].join(","),
            daily: [
                "weather_code",
                "temperature_2m_max",
                "temperature_2m_min",
                "precipitation_probability_max",
                "sunrise",
                "sunset",
                "uv_index_max",
            ].join(","),
            timezone: "auto",
            forecast_days: "7",
        });

        return fetchJson(FORECAST_URL + "?" + params.toString()).then(function (data) {
            return normalizeOpenMeteo(data);
        });
    }

    function normalizeOpenMeteo(data) {
        if (!data || !data.current || !data.hourly || !data.daily) {
            throw new Error("Unexpected weather response");
        }

        var current = data.current;
        var hourly = data.hourly;
        var daily = data.daily;
        var hourIndex = findHourIndex(hourly.time, current.time);
        var isDay = current.is_day === 1;

        return {
            timezone: data.timezone,
            provider: "open-meteo",
            current: {
                time: current.time,
                temperature: current.temperature_2m,
                apparent: current.apparent_temperature,
                humidity: current.relative_humidity_2m,
                weatherCode: current.weather_code,
                isDay: isDay,
                pressure: current.pressure_msl,
                windSpeed: current.wind_speed_10m,
                windDirection: current.wind_direction_10m,
                visibility: valueAt(hourly.visibility, hourIndex),
                uvIndex: valueAt(hourly.uv_index, hourIndex),
            },
            hourly: buildHourly(hourly, hourIndex, 24),
            daily: buildDaily(daily),
        };
    }

    function buildHourly(hourly, hourIndex, limit) {
        var entries = [];
        for (var i = hourIndex; i < hourly.time.length && entries.length < limit; i++) {
            entries.push({
                time: hourly.time[i],
                temperature: valueAt(hourly.temperature_2m, i),
                weatherCode: valueAt(hourly.weather_code, i),
                precipProbability: valueAt(hourly.precipitation_probability, i),
            });
        }
        return entries;
    }

    function buildDaily(daily) {
        var entries = [];
        for (var i = 0; i < daily.time.length; i++) {
            entries.push({
                date: daily.time[i],
                weatherCode: valueAt(daily.weather_code, i),
                tempMax: valueAt(daily.temperature_2m_max, i),
                tempMin: valueAt(daily.temperature_2m_min, i),
                precipProbability: valueAt(daily.precipitation_probability_max, i),
                sunrise: valueAt(daily.sunrise, i),
                sunset: valueAt(daily.sunset, i),
                uvIndexMax: valueAt(daily.uv_index_max, i),
            });
        }
        return entries;
    }

    /* ------------------------------------------------------------------ */
    /* Provider 2: MET Norway (fallback)                                   */
    /* ------------------------------------------------------------------ */

    function fetchMetNorway(latitude, longitude) {
        var lat = Number(latitude).toFixed(4);
        var lon = Number(longitude).toFixed(4);

        return fetchJson(MET_URL + "?lat=" + lat + "&lon=" + lon).then(function (data) {
            var series = data && data.properties && data.properties.timeseries;
            if (!series || !series.length) {
                throw new Error("Unexpected MET Norway response");
            }

            // met.no returns UTC instants; today's sunrise/sunset come from
            // its separate sunrise product (only today's are ever displayed).
            return fetchMetSunrise(lat, lon).catch(function () {
                return null;
            }).then(function (sun) {
                return normalizeMetNorway(series, sun);
            });
        });
    }

    function fetchMetSunrise(lat, lon) {
        var date = new Date();
        var offset = toOffsetString(-date.getTimezoneOffset());
        var today = localIsoDate(date);
        var url =
            MET_SUN_URL +
            "?lat=" + encodeURIComponent(lat) +
            "&lon=" + encodeURIComponent(lon) +
            "&date=" + today +
            "&offset=" + encodeURIComponent(offset);

        return fetchJson(url).then(function (data) {
            var sunrise = data && data.properties && data.properties.sunrise;
            var sunset = data && data.properties && data.properties.sunset;
            return {
                sunrise: sunrise && sunrise.time ? toLocalIso(sunrise.time) : null,
                sunset: sunset && sunset.time ? toLocalIso(sunset.time) : null,
            };
        });
    }

    function normalizeMetNorway(series, sun) {
        var now = Date.now();
        var entries = series.map(function (item) {
            return {
                utc: new Date(item.time).getTime(),
                data: item.data || {},
            };
        });

        // Current conditions: the entry closest to now.
        var currentEntry = entries.reduce(function (best, entry) {
            var bestDiff = Math.abs(best.utc - now);
            var diff = Math.abs(entry.utc - now);
            return diff < bestDiff ? entry : best;
        }, entries[0]);

        var currentSymbol = entrySymbol(currentEntry.data) || "";
        var current = {
            time: toLocalIso(new Date(currentEntry.utc).toISOString()),
            temperature: detail(currentEntry, "air_temperature"),
            // met.no has no feels-like estimate; reuse the measured temp.
            apparent: detail(currentEntry, "air_temperature"),
            humidity: detail(currentEntry, "relative_humidity"),
            weatherCode: symbolToWeatherCode(currentSymbol),
            isDay: !/_night$/.test(currentSymbol),
            pressure: detail(currentEntry, "air_pressure_at_sea_level"),
            windSpeed: met.windSpeedKmh(detail(currentEntry, "wind_speed")),
            windDirection: detail(currentEntry, "wind_from_direction"),
            visibility: null,
            uvIndex: detail(currentEntry, "ultraviolet_index"),
        };

        var hourly = [];
        for (var i = 0; i < entries.length && hourly.length < 24; i++) {
            if (entries[i].utc < currentEntry.utc || !entries[i].data.next_1_hours) {
                continue;
            }
            hourly.push({
                time: toLocalIso(new Date(entries[i].utc).toISOString()),
                temperature: detail(entries[i], "air_temperature"),
                weatherCode: symbolToWeatherCode(entrySymbol(entries[i].data)),
                precipProbability: null, // met.no provides amounts, not probabilities
            });
        }

        var daily = buildMetDaily(entries, sun);
        if (!daily.length) {
            throw new Error("No daily forecast from MET Norway");
        }

        return {
            timezone: localTimeZone(),
            provider: "met-norway",
            current: current,
            hourly: hourly,
            daily: daily,
        };
    }

    function buildMetDaily(entries, sun) {
        var today = localIsoDate(new Date());
        var days = {};
        var dates = [];

        entries.forEach(function (entry) {
            var date = localIsoDate(new Date(entry.utc));
            if (date < today) return;
            if (!days[date]) {
                days[date] = { date: date, temps: [], midday: null, uv: 0 };
                dates.push(date);
            }
            var day = days[date];
            var temp = detail(entry, "air_temperature");
            if (temp != null) day.temps.push(temp);
            var uv = detail(entry, "ultraviolet_index");
            if (uv != null && uv > day.uv) day.uv = uv;

            // Symbol from the entry closest to midday local time.
            var hour = localHour(entry.utc);
            if (hour >= 10 && hour <= 16) {
                if (!day.midday || Math.abs(hour - 13) < Math.abs(day.midday.hour - 13)) {
                    day.midday = { hour: hour, symbol: entrySymbol(entry.data) };
                }
            }
            if (!day.midday && !day.first) {
                day.first = { symbol: entrySymbol(entry.data) };
            }
        });

        dates = dates.slice(0, 7);

        return dates.map(function (date) {
            var day = days[date];
            return {
                date: date,
                weatherCode: symbolToWeatherCode(
                    (day.midday && day.midday.symbol) || (day.first && day.first.symbol) || "",
                ),
                tempMax: day.temps.length ? Math.max.apply(null, day.temps) : null,
                tempMin: day.temps.length ? Math.min.apply(null, day.temps) : null,
                precipProbability: null,
                sunrise: date === today && sun ? sun.sunrise : null,
                sunset: date === today && sun ? sun.sunset : null,
                uvIndexMax: day.uv || null,
            };
        });
    }

    function symbolToWeatherCode(symbol) {
        var base = String(symbol || "").replace(/_(day|night|polartwilight)$/, "");
        var code = MET_SYMBOLS[base];
        if (code != null) return code;
        // Unknown symbol: estimate from cloud cover later, else overcast.
        return 3;
    }

    function entrySymbol(data) {
        var periods = [data.next_1_hours, data.next_6_hours, data.next_12_hours];
        for (var i = 0; i < periods.length; i++) {
            if (periods[i] && periods[i].summary && periods[i].summary.symbol_code) {
                return periods[i].summary.symbol_code;
            }
        }
        return null;
    }

    function detail(entry, key) {
        var details = entry.data && entry.data.instant && entry.data.instant.details;
        return details && typeof details[key] !== "undefined" ? details[key] : null;
    }

    var met = {
        // met.no wind_speed is m/s; the UI displays km/h.
        windSpeedKmh: function (ms) {
            return ms == null ? null : ms * 3.6;
        },
    };

    /* ------------------------------------------------------------------ */
    /* Transport                                                           */
    /* ------------------------------------------------------------------ */

    function fetchJson(url) {
        var controller = typeof AbortController === "function" ? new AbortController() : null;
        var timer = controller
            ? setTimeout(function () { controller.abort(); }, REQUEST_TIMEOUT)
            : null;

        return fetch(url, controller ? { signal: controller.signal } : {}).then(
            function (response) {
                if (timer) clearTimeout(timer);
                if (!response.ok) {
                    throw new Error("Weather request failed (" + response.status + ")");
                }
                return response.json();
            },
            function (error) {
                if (timer) clearTimeout(timer);
                throw error;
            },
        );
    }

    /* ------------------------------------------------------------------ */
    /* Time helpers (browser timezone)                                     */
    /* ------------------------------------------------------------------ */

    function localTimeZone() {
        try {
            return Intl.DateTimeFormat().resolvedOptions().timeZone || "UTC";
        } catch (error) {
            return "UTC";
        }
    }

    // "2026-11-14T15:00" in the browser's timezone for a UTC instant.
    function toLocalIso(utcIso) {
        var date = new Date(utcIso);
        if (isNaN(date.getTime())) return null;
        var parts = new Intl.DateTimeFormat("en-CA", {
            year: "numeric",
            month: "2-digit",
            day: "2-digit",
            hour: "2-digit",
            hour12: false,
            timeZone: localTimeZone(),
        }).formatToParts(date);

        var value = function (type) {
            var part = parts.filter(function (p) { return p.type === type; })[0];
            return part ? part.value : "";
        };
        var hour = value("hour") === "24" ? "00" : value("hour");
        return value("year") + "-" + value("month") + "-" + value("day") + "T" + hour + ":00";
    }

    function localIsoDate(date) {
        var iso = toLocalIso(date.toISOString());
        return iso ? iso.slice(0, 10) : null;
    }

    function localHour(utcMillis) {
        var iso = toLocalIso(new Date(utcMillis).toISOString());
        return iso ? parseInt(iso.slice(11, 13), 10) : 0;
    }

    function toOffsetString(minutes) {
        var sign = minutes < 0 ? "-" : "+";
        var abs = Math.abs(minutes);
        var hours = String(Math.floor(abs / 60)).padStart(2, "0");
        var mins = String(abs % 60).padStart(2, "0");
        return sign + hours + ":" + mins;
    }

    /* ------------------------------------------------------------------ */
    /* Shared helpers                                                      */
    /* ------------------------------------------------------------------ */

    function findHourIndex(times, currentTime) {
        var key = String(currentTime || "").slice(0, 13);
        for (var i = 0; i < times.length; i++) {
            if (String(times[i]).slice(0, 13) === key) {
                return i;
            }
        }
        return 0;
    }

    function valueAt(values, index) {
        return values && typeof values[index] !== "undefined" ? values[index] : null;
    }

    window.WeatherApi = {
        describeWeatherCode: describeWeatherCode,
        compassDirection: compassDirection,
        fetchForecast: fetchForecast,
        fetchLocationName: fetchLocationName,
    };
})();
