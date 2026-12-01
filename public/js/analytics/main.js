(function () {
    "use strict";

    var MIN_DISPLAY_MS = 3000;
    var startedAt = Date.now();
    var FONT = "Poppins, sans-serif";
    var MUTED = "#8A93A5";
    var BORDER = "rgba(228, 232, 240, 0.9)";

    function cardOf(id) {
        var container = document.querySelector(
            '[data-chart-container][data-chart-id="' + id + '"]',
        );
        return container ? container.closest("[data-chart-card]") : null;
    }

    function setState(card, state) {
        var skeleton = card.querySelector("[data-chart-skeleton]");
        var empty = card.querySelector("[data-chart-empty]");
        var error = card.querySelector("[data-chart-error]");

        if (skeleton) skeleton.remove();

        if (empty) empty.hidden = state !== "empty";
        if (error) error.hidden = state !== "error";
    }

    function reveal(card) {
        var skeleton = card.querySelector("[data-chart-skeleton]");
        if (skeleton) skeleton.remove();
    }

    function baseOptions() {
        return {
            chart: {
                fontFamily: FONT,
                toolbar: { show: false },
                zoom: { enabled: false },
                animations: { speed: 450 },
                parentHeightOffset: 0,
            },
            dataLabels: { enabled: false },
            grid: {
                borderColor: BORDER,
                strokeDashArray: 4,
                padding: { left: 8, right: 8 },
            },
            tooltip: { theme: "light" },

            responsive: [
                {
                    breakpoint: 640,
                    options: {
                        xaxis: {
                            labels: {
                                style: { fontSize: "9px", fontFamily: FONT },
                                hideOverlappingLabels: true,
                            },
                        },
                        yaxis: {
                            labels: {
                                style: { fontSize: "9px", fontFamily: FONT },
                            },
                        },
                        legend: { fontSize: "10px", markers: { size: 5 } },
                    },
                },
            ],
        };
    }

    function axisOptions() {
        return {
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                style: { fontSize: "10px", fontFamily: FONT, colors: [MUTED] },
            },
        };
    }

    function unitSuffix(unit) {
        return unit === "%" ? "%" : "";
    }

    function isMissing(value) {
        return (
            value === null ||
            value === undefined ||
            (typeof value === "number" && !isFinite(value))
        );
    }

    function valueFormatter(chart) {
        var unit = unitSuffix(chart.unit);
        return function (value) {
            if (isMissing(value)) return "No data";
            return value.toLocaleString() + unit;
        };
    }

    function axisLabelFormatter(chart) {
        var unit = unitSuffix(chart.unit);
        return function (value) {
            if (typeof value === "string") return value;
            if (isMissing(value)) return "";
            return Math.round(Number(value)) + unit;
        };
    }

    function donutOptions(chart) {
        var options = baseOptions();

        options.chart.type = "donut";
        options.labels = chart.labels;
        options.colors = chart.colors;
        options.series = chart.series;
        options.legend = {
            position: "bottom",
            fontSize: "11px",
            fontFamily: FONT,
            markers: { size: 6 },
            itemMargin: { vertical: 4 },
        };
        options.plotOptions = {
            pie: {
                donut: {
                    size: "72%",
                    labels: {
                        show: true,
                        name: {
                            fontFamily: FONT,
                            fontSize: "12px",
                            color: MUTED,
                        },
                        value: {
                            fontFamily: FONT,
                            fontSize: "18px",
                            fontWeight: 600,
                        },
                        total: {
                            show: true,
                            fontFamily: FONT,
                            fontSize: "11px",
                            color: MUTED,
                            formatter: function (w) {
                                return (
                                    w.globals.seriesTotals.reduce(function (
                                        a,
                                        b,
                                    ) {
                                        return a + b;
                                    }, 0) +
                                    " " +
                                    (chart.unit || "")
                                );
                            },
                        },
                    },
                },
            },
        };
        options.tooltip = {
            theme: "light",
            y: {
                formatter: valueFormatter(chart),
            },
        };

        return options;
    }

    function cartesianOptions(chart) {
        var options = baseOptions();
        var yMax = chart.yMax;

        options.chart.type = chart.type;
        options.colors = chart.colors;
        options.series = chart.series;

        if (chart.horizontal) {
            options.plotOptions = {
                bar: {
                    horizontal: true,
                    distributed: !!chart.distributed,
                    borderRadius: 4,
                    barHeight: "60%",
                },
            };
        } else {
            options.plotOptions = {
                bar: { borderRadius: 4, columnWidth: "55%" },
            };
        }

        options.stroke = {
            curve: "smooth",
            width: chart.type === "line" || chart.type === "area" ? 2.5 : 0,
        };

        if (chart.type === "area") {
            options.fill = {
                type: "gradient",
                gradient: {
                    shadeIntensity: 0.4,
                    opacityFrom: 0.35,
                    opacityTo: 0.05,
                },
            };
        }

        options.xaxis = Object.assign(axisOptions(), {
            categories: chart.labels,
            labels: Object.assign(axisOptions().labels, {
                hideOverlappingLabels: true,
                formatter: axisLabelFormatter(chart),
            }),
        });

        options.yaxis = {
            min: 0,
            max: yMax,
            tickAmount: yMax ? 5 : undefined,
            labels: {
                style: { fontSize: "10px", fontFamily: FONT, colors: [MUTED] },
                formatter: axisLabelFormatter(chart),
            },
        };

        var mobile = options.responsive[0].options;
        mobile.xaxis.labels.formatter = axisLabelFormatter(chart);
        mobile.yaxis.labels.formatter = axisLabelFormatter(chart);

        options.legend = {
            show: chart.series.length > 1,
            position: "top",
            fontSize: "11px",
            fontFamily: FONT,
            markers: { size: 5 },
        };

        options.tooltip = {
            theme: "light",
            y: {
                formatter: valueFormatter(chart),
            },
        };

        if (chart.type === "donut" || chart.type === "pie") {
        }

        return options;
    }
    var MOBILE_QUERY =
        typeof window.matchMedia === "function"
            ? window.matchMedia("(max-width: 640px)")
            : null;

    var MONTH_INDEX = {
        Jan: 0,
        Feb: 1,
        Mar: 2,
        Apr: 3,
        May: 4,
        Jun: 5,
        Jul: 6,
        Aug: 7,
        Sep: 8,
        Oct: 9,
        Nov: 10,
        Dec: 11,
    };

    function aggregateToQuarters(chart) {
        var groups = [];

        chart.labels.forEach(function (label, i) {
            var parts = label.split(" ");
            var month = MONTH_INDEX[parts[0]];
            var quarter =
                month === undefined ? groups.length : Math.floor(month / 3);
            var key = parts[1] + " Q" + (quarter + 1);

            if (!groups.length || groups[groups.length - 1].key !== key) {
                groups.push({
                    key: key,
                    label: "Q" + (quarter + 1) + " " + parts[1],
                    indexes: [],
                });
            }

            groups[groups.length - 1].indexes.push(i);
        });

        var series = chart.series.map(function (serie) {
            return {
                name: serie.name,
                data: groups.map(function (group) {
                    var values = group.indexes
                        .map(function (i) {
                            return serie.data[i];
                        })
                        .filter(function (v) {
                            return v !== null && v !== undefined && isFinite(v);
                        });

                    if (!values.length) return null;

                    var total = values.reduce(function (a, b) {
                        return a + b;
                    }, 0);
                    return chart.yIntegers
                        ? total
                        : Math.round((total / values.length) * 10) / 10;
                }),
            };
        });

        return {
            labels: groups.map(function (g) {
                return g.label;
            }),
            series: series,
        };
    }

    function viewFor(chart) {
        var isTrend = chart.type === "area" || chart.type === "line";
        var onMobile = MOBILE_QUERY && MOBILE_QUERY.matches;

        if (isTrend && onMobile && chart.labels.length > 6) {
            return aggregateToQuarters(chart);
        }

        return chart;
    }

    function renderChart(chart, card) {
        var element = card.querySelector("[data-chart]");
        var view = viewFor(chart);
        var options =
            chart.type === "donut"
                ? donutOptions(chart)
                : cartesianOptions(Object.assign({}, chart, view));

        options.chart.height = "100%";

        var instance = new ApexCharts(element, options);

        return instance.render().then(function () {
            return instance;
        });
    }

    function finish() {
        var remaining = Math.max(0, MIN_DISPLAY_MS - (Date.now() - startedAt));
        setTimeout(function () {
            document
                .querySelectorAll("[data-chart-card] [data-chart-skeleton]")
                .forEach(function (node) {
                    node.remove();
                });
        }, remaining);
    }

    function markAll(state) {
        document.querySelectorAll("[data-chart-card]").forEach(function (card) {
            if (card.querySelector("[data-chart-skeleton]")) {
                setState(card, state);
            }
        });
    }

    function init() {
        var payloadEl = document.getElementById("analytics-payload");
        var cards = document.querySelectorAll("[data-chart-card]");

        if (!cards.length) return;

        if (!payloadEl || !window.ApexCharts) {
            markAll("error");
            finish();
            return;
        }

        var payload;
        try {
            payload = JSON.parse(payloadEl.textContent);
        } catch (error) {
            payload = {};
        }

        var charts = (payload && payload.charts) || {};
        var minDisplay = new Promise(function (resolve) {
            var remaining = Math.max(
                0,
                MIN_DISPLAY_MS - (Date.now() - startedAt),
            );
            setTimeout(resolve, remaining);
        });

        var tasks = [];
        var rendered = [];

        cards.forEach(function (card) {
            var container = card.querySelector("[data-chart-container]");
            var id = container ? container.dataset.chartId : null;
            var chart = charts[id];

            if (!chart || !chart.series) {
                Promise.resolve(minDisplay).then(function () {
                    setState(card, "empty");
                });
                return;
            }

            var renderPromise = renderChart(chart, card).then(
                function (instance) {
                    rendered.push({
                        card: card,
                        chart: chart,
                        instance: instance,
                    });
                    return "ok";
                },
                function () {
                    return "error";
                },
            );

            tasks.push(renderPromise);

            Promise.all([renderPromise, minDisplay]).then(function (result) {
                if (result[0] === "ok") {
                    reveal(card);
                } else {
                    setState(card, "error");
                }
            });
        });

        Promise.allSettled(tasks).then(finish);
        finish();

        function onBreakpointChange(handler) {
            if (MOBILE_QUERY.addEventListener) {
                MOBILE_QUERY.addEventListener("change", handler);
            } else if (MOBILE_QUERY.addListener) {
                MOBILE_QUERY.addListener(handler);
            }
        }

        onBreakpointChange(function () {
            rendered.forEach(function (entry) {
                entry.instance.destroy();
                renderChart(entry.chart, entry.card).then(function (instance) {
                    entry.instance = instance;
                });
            });
        });
    }

    function initFilters() {
        var form = document.querySelector("[data-analytics-filters]");
        var range = form ? form.querySelector("[data-range-select]") : null;

        if (!form || !range) return;

        var dateWrappers = form.querySelectorAll("[data-custom-date]");

        function sync() {
            var isCustom = range.value === "custom";

            dateWrappers.forEach(function (wrapper) {
                wrapper.hidden = !isCustom;
                wrapper.querySelectorAll("input").forEach(function (input) {
                    input.disabled = !isCustom;
                });
            });
        }

        range.addEventListener("change", sync);
        sync();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", function () {
            initFilters();
            init();
        });
    } else {
        initFilters();
        init();
    }
})();
