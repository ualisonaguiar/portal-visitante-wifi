import $ from "jquery";
import { validarEmail, validarCPF } from "./utils/main";

$(function () {
    const form = $("#formRegister");

    // Executar somente na página de cadastro
    if (!form.length) {
        return;
    }

    const nome = $("#nome");
    const tipoDocumento = $("#tipo_documento");
    const documento = $("#documento");
    const email = $("#email");
    const senha = $("#senha");
    const confirmarSenha = $("#senha_confirmation");

    function validarNome() {
        const valor = nome.val().trim();

        nome.val(valor);

        const valido = valor.length > 0;

        nome[0].setCustomValidity(valido ? "" : "Informe seu nome completo.");

        nome.toggleClass("is-valid", valido);
        nome.toggleClass("is-invalid", !valido);

        return valido;
    }

    tipoDocumento.on("change", function () {
        const tipo = $(this).val();

        documento.val("");
        documento.removeAttr("maxlength");
        documento.removeClass("is-valid is-invalid");
        documento[0].setCustomValidity("");

        documento.prop("disabled", !tipo);

        switch (tipo) {
            case "cpf":
                $("#labelDocumento").text("CPF");

                documento.attr({
                    placeholder: "Digite seu CPF",
                    inputmode: "numeric",
                    maxlength: 11,
                });

                break;

            case "rg":
                $("#labelDocumento").text("RG");

                documento.attr({
                    placeholder: "Digite seu RG",
                    inputmode: "text",
                    maxlength: 30,
                });

                break;

            case "passaporte":
                $("#labelDocumento").text("Passaporte");

                documento.attr({
                    placeholder: "Digite seu passaporte",
                    inputmode: "text",
                });

                break;

            default:
                $("#labelDocumento").text("Número do documento");

                documento.attr({
                    placeholder: "Selecione o documento",
                    inputmode: "text",
                });

                break;
        }

        if (tipo) {
            documento.trigger("focus");
        }
    });

    /**
     * Restringir caracteres do documento
     */
    documento.on("input", function () {
        const tipo = tipoDocumento.val();

        let valor = $(this).val();

        if (tipo === "cpf") {
            // Permitir somente números
            valor = valor.replace(/\D/g, "").substring(0, 11);
        } else if (tipo === "rg") {
            // Permitir letras, números, espaços e hífens
            valor = valor.replace(/[^a-zA-Z0-9 -]/g, "").toUpperCase();
        } else if (tipo === "passaporte") {
            // Permitir somente letras e números
            valor = valor.replace(/[^a-zA-Z0-9]/g, "").toUpperCase();
        }

        $(this).val(valor);
        this.setCustomValidity("");
        $(this).removeClass("is-valid is-invalid");
    });

    /**
     * Validar documento
     */
    function validarDocumento() {
        const tipo = tipoDocumento.val();
        const valor = documento.val();

        let valido = false;
        let mensagem = "Informe um documento válido.";

        switch (tipo) {
            case "cpf":
                valido = validarCPF(valor);
                mensagem = "Informe um CPF válido com 11 números.";

                break;

            case "rg":
                const rg = valor.trim().replace(/ +/g, " ");
                documento.val(rg);
                valido =
                    /^[A-Z0-9][A-Z0-9 -]*$/.test(rg) &&
                    /\d/.test(rg) &&
                    rg.length <= 30;
                mensagem =
                    "Informe um RG válido, contendo números, letras, espaços ou hífens.";

                break;

            case "passaporte":
                valido = /^[a-zA-Z0-9]+$/.test(valor);
                mensagem = "Informe um passaporte válido.";

                break;
        }

        $("#feedbackDocumento").text(mensagem);

        documento[0].setCustomValidity(valido ? "" : mensagem);

        documento.toggleClass("is-valid", valido);
        documento.toggleClass("is-invalid", !valido);

        return valido;
    }

    /**
     * Validar campo de e-mail
     */
    function validarCampoEmail() {
        const valor = email.val().trim();

        email.val(valor);
        email[0].setCustomValidity("");

        const valido = validarEmail(valor) && email[0].validity.valid;

        email[0].setCustomValidity(valido ? "" : "Informe um e-mail válido.");

        email.toggleClass("is-valid", valido);
        email.toggleClass("is-invalid", !valido);

        return valido;
    }

    /**
     * Validar confirmação de senha
     */
    function validarSenha() {
        const valido =
            senha.val().length >= 8 && senha.val() === confirmarSenha.val();

        confirmarSenha[0].setCustomValidity(
            valido ? "" : "As senhas devem ser iguais e válidas.",
        );
        confirmarSenha.toggleClass("is-valid", valido);
        confirmarSenha.toggleClass("is-invalid", !valido);

        return valido;
    }

    /**
     * Validar documento ao sair do campo
     */
    documento.on("blur", function () {
        validarDocumento();
    });

    /**
     * Validar e-mail ao sair do campo
     */
    email.on("blur", function () {
        validarCampoEmail();
    });

    email.on("input", function () {
        this.setCustomValidity("");
        $(this).removeClass("is-valid is-invalid");
    });

    /**
     * Validar confirmação de senha
     */
    confirmarSenha.on("blur", function () {
        validarSenha();
    });

    senha.add(confirmarSenha).on("input", function () {
        confirmarSenha[0].setCustomValidity("");
        confirmarSenha.removeClass("is-valid is-invalid");
    });

    /**
     * Validar nome ao sair do campo
     */
    nome.on("blur", function () {
        validarNome();
    });

    /**
     * Limpar validação ao digitar
     */
    nome.on("input", function () {
        this.setCustomValidity("");
        $(this).removeClass("is-valid is-invalid");
    });

    /**
     * Validar formulário antes do envio
     */
    form.on("submit", function (event) {
        const documentoValido = validarDocumento();
        const emailValido = validarCampoEmail();
        const senhaValida = validarSenha();

        if (
            !this.checkValidity() ||
            !documentoValido ||
            !emailValido ||
            !senhaValida
        ) {
            event.preventDefault();
            event.stopPropagation();
            form.addClass("was-validated");
            form.find(":invalid").filter(":enabled").first().trigger("focus");
            return;
        }
        form.addClass("was-validated");
    });
});
