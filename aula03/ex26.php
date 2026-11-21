<?php
/*
 * Exercício 26 — Antes de Sair de Casa: o Operador de Negação (!)
 * Bônus — Operador Ternário e Negação (Desafio)
 *
 * O operador ! (NÃO) inverte um booleano:
 *     !true  → false
 *     !false → true
 *
 * Enunciado:
 * Antes de sair, Joaozinho confere a casa. Use as variáveis abaixo.
 * 1. Exiba com var_dump() o valor de $portaTrancada e de !$portaTrancada.
 * 2. Usando if com !, exiba um alerta para cada problema:
 *    - se a porta NÃO estiver trancada → "Tranque a porta!"
 *    - se o gás NÃO estiver desligado  → "Desligue o gás!"
 *    - se a janela NÃO estiver fechada → "Feche a janela!"
 * 3. Crie $casaSegura: verdadeira quando a porta está trancada E o gás
 *    desligado E a janela fechada.
 * 4. Usando if/else com !$casaSegura, exiba "Ainda não dá para sair." ou
 *    "Tudo certo, pode sair!".
 * 5. Usando um ternário com !, guarde em $guardaChuva:
 *    'Não precisa de guarda-chuva' se NÃO estiver chovendo,
 *    ou 'Leve o guarda-chuva' caso contrário. Exiba a mensagem.
 * 6. Pegadinha: exiba com var_dump() as duas expressões abaixo e explique
 *    em um comentário por que os resultados são diferentes:
 *       !$portaTrancada && $gasDesligado
 *       !($portaTrancada && $gasDesligado)
 *
 * Restrições:
 * - Use apenas PHP básico (if/else, &&, ||, !, ternário, sem laços).
 */

$portaTrancada = false;
$gasDesligado  = false;
$janelaFechada = false;
$estaChovendo  = true;

// Escreva seu código abaixo:
