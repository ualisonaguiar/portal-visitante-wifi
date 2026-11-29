import $ from "jquery";

$(function () {
    const mfa = $("#mfa");

    if (!mfa.length) {
        return;
    }

    const codigo = $("#codigo");
    const contador = $("#contadorMfa");
    const contadorReenvio = $("#contadorReenvio");
    const btnConfirmar = $("#btnConfirmar");
    const btnReenviar = $("#btnReenviar");
    const status = $("#mfaStatus");

    const inicio = performance.now();

    const segundosIniciais = Number(mfa.data("segundos"));
    const reenvioInicial = Number(mfa.data("reenvio"));
    const sessaoInicial = Number(mfa.data("sessao"));

    /**
     * Permitir somente números.
     */
    codigo.on("input", function () {
        const valor = $(this).val().replace(/\D/g, "").substring(0, 6);

        $(this).val(valor);
        $(this).removeClass("is-invalid");
    });

    /**
     * Formatar contador no padrão MM:SS.
     */
    function formatarTempo(segundos) {
        const minutos = Math.floor(segundos / 60);
        const restante = segundos % 60;

        return (
            String(minutos).padStart(2, "0") +
            ":" +
            String(restante).padStart(2, "0")
        );
    }

    /**
     * Atualizar os contadores.
     */
    function atualizarContador() {
        const decorrido = Math.floor((performance.now() - inicio) / 1000);

        const segundos = Math.max(0, segundosIniciais - decorrido);

        const reenvio = Math.max(0, reenvioInicial - decorrido);

        const sessao = Math.max(0, sessaoInicial - decorrido);

        contador.text(formatarTempo(segundos));

        if (segundos <= 0) {
            status.text("Código expirado. Solicite um novo código.");

            contador.removeClass("text-primary").addClass("text-danger");
        } else if (segundos <= 30) {
            contador.removeClass("text-primary").addClass("text-danger");
        }

        btnConfirmar.prop("disabled", segundos <= 0 || sessao <= 0);

        btnReenviar.prop("disabled", reenvio > 0 || sessao <= 0);

        contadorReenvio.text(
            reenvio > 0 ? "(" + formatarTempo(reenvio) + ")" : "",
        );

        if (sessao <= 0) {
            status.text("Sua autenticação expirou. Clique em Sair.");
        }
    }

    atualizarContador();

    setInterval(atualizarContador, 1000);
});
