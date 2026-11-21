<?php
/*
 * Exercício 17 — Boletim com Situação Final
 * Nível 4 — Desafio
 *
 * Enunciado:
 * A partir do array $turma abaixo, para CADA um dos 3 alunos:
 * 1. Calcule a média das 3 notas.
 * 2. Defina a situação com if / else if / else:
 *    - Se a frequência for menor que 75     → "Reprovado por falta"
 *      (mesmo que a média seja alta!)
 *    - Se a média for maior ou igual a 7    → "Aprovado"
 *    - Se a média for maior ou igual a 5    → "Recuperação"
 *    - Caso contrário                       → "Reprovado por nota"
 * 3. Exiba uma linha por aluno: "Ana - Média: 8 - Frequência: 90% - Aprovado".
 * 4. Por fim, usando &&, verifique se TODOS os alunos foram aprovados e
 *    exiba "Turma 100% aprovada!" ou "Nem todos os alunos foram aprovados.".
 *
 * Dica: guarde a situação de cada aluno em uma variável (ex.: $situacaoAna)
 *       para conseguir usá-la no item 4.
 *
 * Restrições:
 * - Use apenas PHP básico (acesso direto pelos índices, if/else, sem laços).
 */

$turma = [
    ['nome' => 'Ana',    'notas' => [8, 7.5, 8.5], 'frequencia' => 90],
    ['nome' => 'Bruno',  'notas' => [9, 8, 10],    'frequencia' => 70],
    ['nome' => 'Camila', 'notas' => [5, 6, 4],     'frequencia' => 85]
];

// Escreva seu código abaixo:
