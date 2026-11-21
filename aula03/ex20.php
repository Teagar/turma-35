<?php
/*
 * Exercício 20 — Análise de Empréstimo Bancário
 * Nível 4 — Desafio
 *
 * Enunciado:
 * O banco só aprova um empréstimo se TODAS as regras abaixo forem atendidas:
 *    a) o cliente tem entre 18 e 70 anos (inclusive);
 *    b) o cliente NÃO tem restrição no nome (use !$cliente['nome_sujo']);
 *    c) a parcela mensal não passa de 30% da renda mensal.
 *
 * A partir do array $cliente abaixo:
 * 1. Use readline() para pedir o valor do empréstimo e a quantidade de parcelas.
 * 2. Calcule o valor total com juros de 10% (valor * 1.10) e o valor da
 *    parcela (total / parcelas).
 * 3. Calcule o limite da parcela (30% da renda).
 * 4. Crie uma variável booleana para cada regra ($idadeOk, $nomeOk, $parcelaOk)
 *    e exiba, com if/else, uma linha de "OK" ou "REPROVADO" para cada regra,
 *    explicando o motivo.
 * 5. Combine as três regras com && em $aprovado e exiba o resultado final:
 *    - "Empréstimo APROVADO: 12x de R$ X"
 *    - "Empréstimo NEGADO"
 * 6. Teste com valores diferentes (ex.: 6000 em 12x, e 20000 em 10x).
 *
 * Restrições:
 * - Use apenas PHP básico (if/else, &&, ||, !, sem laços).
 */

$cliente = [
    'nome'       => 'Leo Motta',
    'idade'      => 34,
    'renda'      => 3000.00,
    'nome_sujo'  => false
];

// Escreva seu código abaixo:
