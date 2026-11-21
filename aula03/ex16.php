<?php
/*
 * Exercício 16 — Caixa Eletrônico
 * Nível 4 — Desafio
 *
 * Enunciado:
 * A partir do array $conta abaixo:
 * 1. Use readline() para pedir o valor do saque.
 * 2. Valide o saque com if / else if / else, na seguinte ordem:
 *    - Se o valor for menor ou igual a 0       → "Valor inválido"
 *    - Se o valor for maior que o limite diário → "Valor acima do limite diário de R$ X"
 *    - Se o valor for maior que o saldo         → "Saldo insuficiente. Seu saldo é R$ X"
 *    - Caso contrário: desconte o valor do saldo ($conta['saldo']),
 *      e exiba "Saque de R$ X realizado. Novo saldo: R$ Y".
 * 3. Depois das validações, se o saldo final ficar abaixo de R$ 100,
 *    exiba um aviso: "Atenção: saldo baixo!".
 *
 * Restrições:
 * - Use apenas PHP básico (if / else if / else, sem laços).
 */

$conta = [
    'titular'       => 'Thiago',
    'saldo'         => 350.00,
    'limite_diario' => 500.00
];

// Escreva seu código abaixo:
