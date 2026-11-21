<?php
/*
 * Exercício 12 — Comparando Pessoas do Cadastro
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * A partir do array multidimensional $pessoas abaixo:
 * 1. Guarde em variáveis o nome completo (nome + sobrenome) de cada pessoa.
 * 2. Usando if / else if / else, descubra quem é a pessoa MAIS VELHA
 *    (ou se as duas têm a mesma idade) e exiba o resultado.
 * 3. Usando if/else, descubra quem é a pessoa MAIS ALTA e exiba
 *    a diferença de altura entre as duas.
 * 4. Usando if, exiba "Wagner Moura tem dois números cadastrados"
 *    caso a pessoa '342' possua 2 números (use count()).
 *
 * Restrições:
 * - Use apenas PHP básico (acesso direto pelas chaves, if/else, sem laços).
 */

$pessoas = [
    '342' => [
        'nome'      => 'Wagner',
        'sobrenome' => 'Moura',
        'idade'     => 44,
        'altura'    => 1.74,
        'numeros'   => ['75999999991', '75999999990']
    ],
    '123' => [
        'nome'      => 'Leo',
        'sobrenome' => 'Motta',
        'idade'     => 34,
        'altura'    => 1.84,
        'numeros'   => ['75999999999']
    ]
];

// Escreva seu código abaixo:
