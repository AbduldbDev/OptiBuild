(function initOptiBuild() {
    if (window.AOS)
        AOS.init({
            duration: 800,
            easing: "ease-out-cubic",
            once: true,
            offset: 60,
        });

    const SOPS = {
        disruption: [
            "Project Management",
            "Labor & Manpower",
            "Material Supply",
            "Financial Constraints",
            "Weather & Site Conditions",
            "Permits & Regulations",
        ],
        cost: [
            "Material Prices",
            "Design Changes",
            "Labor Costs",
            "Equipment & Logistics",
            "Scope Adjustments",
            "Taxes, Fees & Permits",
        ],
    };
    const LEVELS = [
        {
            max: 20,
            name: "Very Low",
            text: "Negligible risk, no intervention required",
            fg: "text-risk-very-low",
            bg: "bg-risk-very-low",
            tint: "bg-risk-very-low-tint",
        },
        {
            max: 40,
            name: "Low",
            text: "Minor risk, monitoring required",
            fg: "text-risk-low",
            bg: "bg-risk-low",
            tint: "bg-risk-low-tint",
        },
        {
            max: 60,
            name: "Moderate",
            text: "Noticeable risk, mitigation recommended",
            fg: "text-risk-moderate",
            bg: "bg-risk-moderate",
            tint: "bg-risk-moderate-tint",
        },
        {
            max: 80,
            name: "High",
            text: "Serious risk, immediate action required",
            fg: "text-risk-high",
            bg: "bg-risk-high",
            tint: "bg-risk-high-tint",
        },
        {
            max: 100,
            name: "Very High",
            text: "Critical risk, urgent intervention needed",
            fg: "text-risk-very-high",
            bg: "bg-risk-very-high",
            tint: "bg-risk-very-high-tint",
        },
    ];
    const levelOf = (p) => LEVELS.find((l) => p <= l.max) || LEVELS[4];

    const sliders = document.getElementById("simSliders");
    const bars = document.getElementById("simBars");
    const tabD = document.getElementById("tabDisruption");
    const tabC = document.getElementById("tabCost");
    const pct = document.getElementById("simPct");
    const arc = document.getElementById("simArc");
    const chip = document.getElementById("simChip");
    const interp = document.getElementById("simInterp");
    if (!sliders || !bars) return;

    const ON = "bg-primary text-on-primary shadow-sm";
    const OFF = "text-on-surface-variant hover:text-primary";
    let mode = "disruption";
    let scores = [];

    function setTabs() {
        tabD.className = `h-10 rounded-full font-label-md text-label-md transition-all ${mode === "disruption" ? ON : OFF}`;
        tabC.className = `h-10 rounded-full font-label-md text-label-md transition-all ${mode === "cost" ? ON : OFF}`;
    }

    function build() {
        const cats = SOPS[mode];
        scores = cats.map(() => 3);
        setTabs();
        sliders.innerHTML = cats
            .map(
                (c, i) =>
                    `<div><div class="flex justify-between items-center mb-space-xs"><label class="font-label-md text-label-md text-text-primary" for="s${i}">${c}</label><span class="font-caption text-caption text-primary font-bold" id="v${i}">3</span></div><input class="w-full accent-primary-container cursor-pointer" id="s${i}" data-i="${i}" type="range" min="1" max="5" step="1" value="3" /></div>`,
            )
            .join("");
        sliders.querySelectorAll("input").forEach((el) =>
            el.addEventListener("input", (e) => {
                const i = +e.target.dataset.i;
                scores[i] = +e.target.value;
                document.getElementById("v" + i).textContent = e.target.value;
                compute();
            }),
        );
        compute();
    }

    function compute() {
        const cats = SOPS[mode];
        const risks = scores.map((s) => (s / 5) * 100);
        const total = risks.reduce((a, r) => a + r / cats.length, 0); // equal weights
        const lv = levelOf(total);
        pct.textContent = total.toFixed(1).replace(/\.0$/, "");
        arc.setAttribute(
            "stroke-dashoffset",
            (263.89 * (1 - total / 100)).toFixed(1),
        );
        arc.setAttribute("class", `${lv.fg} transition-all duration-500`);
        chip.className = `inline-flex items-center px-space-sm py-space-xs rounded-full font-caption text-caption font-semibold ${lv.tint} ${lv.fg}`;
        chip.textContent = "● " + lv.name;
        interp.textContent = lv.text;
        bars.innerHTML = cats
            .map((c, i) => {
                const l = levelOf(risks[i]);
                return `<div><div class="flex justify-between font-caption text-caption text-text-primary mb-space-xs"><span>${c}</span><span class="font-bold ${l.fg}">${risks[i]}%</span></div><div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden"><div class="${l.bg} h-full rounded-full transition-all duration-500" style="width:${risks[i]}%"></div></div></div>`;
            })
            .join("");
    }

    tabD.addEventListener("click", () => {
        mode = "disruption";
        build();
    });
    tabC.addEventListener("click", () => {
        mode = "cost";
        build();
    });
    build();
})();
