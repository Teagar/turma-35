<?php
/*
 * Exercício 24 — Vitrine da Loja com Ternário
 * Bônus — Operador Ternário (Intermediário)
 *
 * Enunciado:
 * A partir do array $produtos abaixo e da variável $clienteVip:
 * 1. Para cada um dos 3 produtos, use ternários para descobrir:
 *    - a disponibilidade: 'Disponível' se o estoque for maior que 0,
 *      ou 'Esgotado' caso contrário;
 *    - o preço final: clientes VIP pagam 10% a menos (preco * 0.9),
 *      os demais pagam o preço normal.
 * 2. Exiba uma linha por produto, por exemplo:
 *       celular - R$ 720 - Disponível
 * 3. Use readline() para perguntar "Você é cliente VIP? (s/n)" e guarde em
 *    $clienteVip o resultado de trim(...) == 's' (isso já é um booleano!).
 *
 * Restrições:
 * - Use o operador ternário (sem if/else e sem laços).
 */

$produtos = [
    'celular'  => ['preco' => 800,  'estoque' => 5],
    'notebook' => ['preco' => 1600, 'estoque' => 0],
    'mouse'    => ['preco' => 200,  'estoque' => 12]
];

// Escreva seu código abaixo:
