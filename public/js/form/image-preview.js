document.addEventListener("DOMContentLoaded", () => {
    const logoInput = document.getElementById("image-input");
    const logoPreview = document.getElementById("image-preview");

    if (!logoInput || !logoPreview) return;

    logoInput.addEventListener("change", () => {
        const file = logoInput.files?.[0];

        if (!file) return;

        if (!["image/jpeg", "image/png", "image/webp"].includes(file.type)) {
            logoInput.value = "";
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            logoInput.value = "";
            return;
        }

        logoPreview.src = URL.createObjectURL(file);
    });
});
