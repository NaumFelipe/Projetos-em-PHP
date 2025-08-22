<?php

echo "Bem-vindo(a) ao StreamMax!\n";

$nomeFilme = "Gente Grande";
$nomeFilme = "It: A Coisa";
$nomeFilme = "Thor: Ragnarok";

$anoLancamento = 2010;

$quantidadeDeNotas = $argc - 1;
$notas = [];

for ($contador = 1; $contador < $argc; $contador ++) {
    $notas[] = (float) $argv[$contador];
}


$notaFilme = array_sum($notas) / $quantidadeDeNotas;
$planoPrime = true;


$incluidoNoPlano = $planoPrime || $anoLancamento < 2010;

echo "Nome do filme: " . $nomeFilme . "\n";
echo "Nota do filme: $notaFilme\n";
echo "Ano de lançamento: $anoLancamento\n";

if ($anoLancamento > 2010) {
    echo "Esse filme é um lançamento\n";   
} elseif($anoLancamento > 2000 && $anoLancamento <= 2010) {
    echo "Esse filme é um lançamento recente\n";
}  else {
    echo "Esse filme não é um lançamento\n";
}

$genero = match ($nomeFilme) {
    "Gente Grande" => "Comédia",
    "It: A Coisa" => "Terror",
    "Thor: Ragnarok" => "Super-herói",
    default => "Gênero desconhecido",
};

echo "Gênero do filme: $genero\n";

$filme = [
    "nome" =>"Gente Grande",
    "nota" => 7.5,
    "ano" => 2010,
    "genero" => "Comédia",
    
];

echo $filme["nome"];