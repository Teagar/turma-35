<?php
/*
 * Exercício 15 — O Boletim Completo
 * Nível 4 — Desafio
 *
 * Enunciado:
 * Cada aluno é um array associativo dentro do array $turma (como na aula 02).
 * Com foreach ($turma as $aluno), para cada aluno:
 * 1. Calcule a média das 3 notas ($aluno['nota1'] ...).
 * 2. Defina a situação, NESTA ordem:
 *    - mais de 5 faltas        → "Reprovado por falta" (mesmo com média alta!)
 *    - média maior ou igual a 7 → "Aprovado"
 *    - média maior ou igual a 5 → "Recuperação"
 *    - senão                    → "Reprovado por nota"
 * 3. Exiba "Helena - Média: 8 - Faltas: 2 - Aprovado".
 * 4. No fim, exiba quantos alunos ficaram em cada grupo
 *    (os dois "Reprovado" contam juntos).
 *
 * Saída esperada:
 *   Helena - Média: 8 - Faltas: 2 - Aprovado
 *   Igor - Média: 5 - Faltas: 1 - Recuperação
 *   Joana - Média: 9 - Faltas: 6 - Reprovado por falta
 *   Kauã - Média: 6 - Faltas: 0 - Recuperação
 *   Aprovados: 1 | Recuperação: 2 | Reprovados: 1
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break). Sem max(), min(), array_sum() ou outras funções prontas de array (count() pode).
 */

$turma = [
    ['nome' => 'Helena', 'nota1' => 8, 'nota2' => 7,  'nota3' => 9, 'faltas' => 2],
    ['nome' => 'Igor',   'nota1' => 5, 'nota2' => 6,  'nota3' => 4, 'faltas' => 1],
    ['nome' => 'Joana',  'nota1' => 9, 'nota2' => 10, 'nota3' => 8, 'faltas' => 6],
    ['nome' => 'Kauã',   'nota1' => 6, 'nota2' => 5,  'nota3' => 7, 'faltas' => 0]
];

// Escreva seu código abaixo:
