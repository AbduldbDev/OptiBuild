function sumInputs(selector) {
    return Array.from(document.querySelectorAll(selector)).reduce(
        (t, el) => t + (parseFloat(el.value) || 0),
        0,
    );
}

function refreshTotals() {
    document.querySelectorAll("[data-total-for]").forEach((el) => {
        const m = el.dataset.totalFor;
        el.textContent =
            "Category total: " +
            sumInputs('[data-category-input="' + m + '"]').toFixed(2);
    });
    document.querySelectorAll("[data-indicator-total]").forEach((el) => {
        const g = el.dataset.indicatorTotal;
        el.textContent =
            "Indicator total: " +
            sumInputs('[data-indicator-input="' + g + '"]').toFixed(2);
    });
}

document.addEventListener("input", refreshTotals);
document.addEventListener("DOMContentLoaded", refreshTotals);
