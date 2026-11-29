document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".toggle-password").forEach((button) => {
        const password = document.getElementById(button.dataset.target);

        if (!password) {
            return;
        }

        button.addEventListener("click", () => {
            const showPassword = password.type === "password";
            password.type = showPassword ? "text" : "password";
            button.innerHTML = showPassword
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';

            button.setAttribute(
                "aria-label",
                showPassword ? "Ocultar senha" : "Mostrar senha",
            );
            button.setAttribute("aria-pressed", String(showPassword));
        });
    });
});
