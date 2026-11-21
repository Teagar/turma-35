<?php
/*
 * Exercício 15 — Carrinho com Frete Grátis
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * A partir do array $carrinho abaixo:
 * 1. Calcule o subtotal de cada item (preco * quantidade) e o total do carrinho.
 * 2. O frete custa R$ 25, mas é GRÁTIS se o total for de R$ 300 ou mais
 *    OU se o cliente for VIP ($carrinho['cliente_vip']).
 * 3. Crie a variável booleana $freteGratis usando ||.
 * 4. Usando if/else, defina o valor de $frete (0 ou 25).
 * 5. Exiba o total dos produtos, o frete e o total a pagar.
 * 6. Teste mudando 'cliente_vip' para true e a quantidade de itens.
 *
 * Restrições:
 * - Use apenas PHP básico (acesso direto pelos índices, if/else, sem laços).
 */

$carrinho = [
    'cliente'     => 'Fernanda',
    'cliente_vip' => false,
    'itens' => [
        ['produto' => 'Camiseta', 'preco' => 59.90, 'quantidade' => 2],
        ['produto' => 'Boné',     'preco' => 45.00, 'quantidade' => 1],
        ['produto' => 'Meia',     'preco' => 15.00, 'quantidade' => 3]
    ]
];

// Escreva seu código abaixo:
