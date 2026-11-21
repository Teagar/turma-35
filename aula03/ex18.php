<?php
/*
 * Exercício 18 — Classificando Triângulos
 * Nível 4 — Desafio
 *
 * Enunciado:
 * 1. Use readline() para pedir os 3 lados de um triângulo ($a, $b e $c).
 * 2. Verifique se os lados FORMAM um triângulo. Isso acontece quando
 *    cada lado é menor que a soma dos outros dois:
 *       $a < $b + $c   E   $b < $a + $c   E   $c < $a + $b
 * 3. Se não formar, exiba "Esses lados não formam um triângulo".
 * 4. Se formar, classifique com if / else if / else:
 *    - os 3 lados iguais          → "Equilátero"
 *    - apenas 2 lados iguais       → "Isósceles"
 *      (dica: $a == $b || $a == $c || $b == $c)
 *    - todos os lados diferentes   → "Escaleno"
 *
 * Restrições:
 * - Use apenas PHP básico (if / else if / else, &&, ||, sem laços).
 */

// Escreva seu código abaixo:
