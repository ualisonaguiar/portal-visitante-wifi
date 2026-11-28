<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Cpf implements ValidationRule
{
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        $cpf = (string) $value;

        if (
            !preg_match('/^\d{11}$/D', $cpf) ||
            preg_match('/^(\d)\1{10}$/', $cpf)
        ) {
            $fail('Informe um CPF válido.');
            return;
        }

        for ($t = 9; $t <= 10; $t++) {
            $soma = 0;

            for ($i = 0; $i < $t; $i++) {
                $soma += (int) $cpf[$i] * (($t + 1) - $i);
            }

            $digito = (($soma * 10) % 11) % 10;

            if ((int) $cpf[$t] !== $digito) {
                $fail('Informe um CPF válido.');
                return;
            }
        }
    }
}
