import $ from "jquery";

$(function () {
    const form = $("#formResetPassword");

    if (!form.length) {
        return;
    }

    const senha = $("#senha");
    const confirmarSenha = $("#senha_confirmation");

    function validarSenha() {
        const senhaValida =
            senha.val().length >= 8 &&
            new TextEncoder().encode(senha.val()).length <= 72;

        const valido = senhaValida && senha.val() === confirmarSenha.val();

        senha[0].setCustomValidity(
            senhaValida ? "" : "Informe uma senha válida.",
        );

        confirmarSenha[0].setCustomValidity(
            valido ? "" : "As senhas devem ser iguais e válidas.",
        );

        confirmarSenha.toggleClass("is-valid", valido);
        confirmarSenha.toggleClass("is-invalid", !valido);

        return valido;
    }

    confirmarSenha.on("blur", function () {
        validarSenha();
    });

    senha.add(confirmarSenha).on("input", function () {
        senha[0].setCustomValidity("");
        confirmarSenha[0].setCustomValidity("");

        confirmarSenha.removeClass("is-valid is-invalid");
    });

    form.attr("novalidate", true);

    form.on("submit", function (event) {
        const senhaValida = validarSenha();

        if (!senhaValida || !this.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();

            form.addClass("was-validated");

            form.find(":invalid").filter(":enabled").first().trigger("focus");

            return;
        }

        form.addClass("was-validated");
    });
});
