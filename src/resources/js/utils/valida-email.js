/**
 * Validação de e-mail
 */
export function validarEmail(valor) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    return regex.test(valor);
}
