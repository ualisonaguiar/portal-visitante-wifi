import "bootstrap";

document.addEventListener("DOMContentLoaded", () => {
    const password = document.getElementById("senha");
    const togglePassword = document.getElementById("togglePassword");

    if (password && togglePassword) {
        togglePassword.addEventListener("click", () => {
            const showPassword = password.type === "password";

            password.type = showPassword ? "text" : "password";

            togglePassword.innerHTML = showPassword
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';

            togglePassword.setAttribute(
                "aria-label",
                showPassword ? "Ocultar senha" : "Mostrar senha",
            );

            togglePassword.setAttribute("aria-pressed", String(showPassword));
        });
    }
});
