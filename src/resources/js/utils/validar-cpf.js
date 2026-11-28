/**
 * Validação de CPF
 */
export function validarCPF(cpf) {
    cpf = cpf.replace(/\D/g, "");

    // Verificar quantidade de dígitos
    if (cpf.length !== 11) {
        return false;
    }

    // Rejeitar números repetidos
    if (/^(\d)\1{10}$/.test(cpf)) {
        return false;
    }

    // Primeiro dígito verificador
    let soma = 0;

    for (let i = 0; i < 9; i++) {
        soma += Number(cpf[i]) * (10 - i);
    }

    let digito = (soma * 10) % 11;

    if (digito === 10) {
        digito = 0;
    }

    if (digito !== Number(cpf[9])) {
        return false;
    }

    // Segundo dígito verificador
    soma = 0;

    for (let i = 0; i < 10; i++) {
        soma += Number(cpf[i]) * (11 - i);
    }

    digito = (soma * 10) % 11;

    if (digito === 10) {
        digito = 0;
    }

    return digito === Number(cpf[10]);
}
