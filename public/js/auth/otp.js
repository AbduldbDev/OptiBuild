document.addEventListener("DOMContentLoaded", () => {
    const boxes = Array.from(document.querySelectorAll(".otp-box"));
    const hidden = document.getElementById("otp-value");
    const verifyBtn = document.getElementById("verify-btn");

    const timerEl = document.getElementById("timer");
    const waitEl = document.getElementById("resend-wait");
    const readyEl = document.getElementById("resend-ready");
    const resendForm = document.getElementById("resend-form");

    // Stop if this page does not contain the OTP elements.
    if (!boxes.length || !hidden || !verifyBtn) {
        console.error(
            "OTP elements were not found. Check your Blade element IDs.",
        );
        return;
    }

    // OTP input handling
    function sync() {
        const code = boxes.map((box) => box.value).join("");
        hidden.value = code;
        verifyBtn.disabled = code.length !== 6;
    }

    boxes.forEach((box, index) => {
        box.addEventListener("input", () => {
            box.value = box.value.replace(/\D/g, "").slice(-1);

            if (box.value && index < boxes.length - 1) {
                boxes[index + 1].focus();
            }

            sync();
        });

        box.addEventListener("keydown", (event) => {
            if (event.key === "Backspace" && !box.value && index > 0) {
                boxes[index - 1].value = "";
                boxes[index - 1].focus();
                sync();
            } else if (event.key === "ArrowLeft" && index > 0) {
                boxes[index - 1].focus();
            } else if (event.key === "ArrowRight" && index < boxes.length - 1) {
                boxes[index + 1].focus();
            }
        });

        box.addEventListener("focus", () => box.select());

        box.addEventListener("paste", (event) => {
            event.preventDefault();

            const digits = (event.clipboardData?.getData("text") || "")
                .replace(/\D/g, "")
                .slice(0, boxes.length);

            boxes.forEach((input, i) => {
                input.value = digits[i] || "";
            });

            const nextIndex = Math.min(digits.length, boxes.length - 1);
            boxes[nextIndex].focus();

            sync();
        });
    });

    // Handle mobile devices that autofill a one-time code.
    boxes[0].addEventListener("input", sync);
    boxes[0].focus();

    // Resend countdown
    if (!timerEl || !waitEl || !readyEl || !resendForm) {
        console.warn("OTP resend timer elements were not found.");
        return;
    }

    const DURATION = 180;
    const KEY = "otp_resend_end";

    function saveEnd() {
        const endTime = Date.now() + DURATION * 1000;

        try {
            sessionStorage.setItem(KEY, String(endTime));
        } catch (error) {
            // Continue without session storage if unavailable.
        }

        return endTime;
    }

    function getEnd() {
        try {
            const saved = Number(sessionStorage.getItem(KEY));

            if (saved > Date.now()) {
                return saved;
            }
        } catch (error) {
            // Continue without session storage if unavailable.
        }

        return saveEnd();
    }

    let end = getEnd();
    let interval;

    function tick() {
        const remaining = Math.max(0, Math.ceil((end - Date.now()) / 1000));

        const minutes = String(Math.floor(remaining / 60)).padStart(2, "0");
        const seconds = String(remaining % 60).padStart(2, "0");

        timerEl.textContent = `${minutes}:${seconds}`;

        if (remaining === 0) {
            waitEl.classList.add("hidden");
            readyEl.classList.remove("hidden");

            if (interval) {
                clearInterval(interval);
            }
        } else {
            waitEl.classList.remove("hidden");
            readyEl.classList.add("hidden");
        }
    }

    tick();
    interval = setInterval(tick, 1000);

    // The page reloads after the resend form is submitted.
    // The controller should issue a new OTP and enforce resend limits.
    resendForm.addEventListener("submit", () => {
        saveEnd();
    });
});
