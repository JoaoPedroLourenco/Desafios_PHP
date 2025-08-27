<?php
$matriz = [ 
  [0,0,0,0,0], 
  [0,1,0,0,0], 
  [0,1,1,0,0], 
  [0,1,0,0,0], 
  [0,0,0,0,0] 
];

for($i = 0; $i < count($matriz); $i++){
  for($j = 0; $j < count($matriz[$i]); $j++){
    echo $matriz[$i][$j] . " ";
  }
  echo PHP_EOL;
}

$linhaInicial = intval(readline("Informe a linha inicial: ")) - 1;
$colunaInicial = intval(readline("Informe a coluna inicial: ")) - 1;

$linhaMeio = intval(readline("Informe a linha do meio: ")) - 1;
$colunaMeio = intval(readline("Informe a coluna do meio: ")) - 1;

$linhaFinal = intval(readline("Informe a linha final: ")) - 1;
$colunaFinal = intval(readline("Informe a coluna final: ")) - 1;


if($linhaInicial < 0 || $linhaInicial >= 5 || $colunaInicial < 0 ||  $colunaInicial >= 5 || $linhaMeio < 0 ||  $linhaMeio >= 5 || $colunaMeio >= 5 || $colunaMeio < 0 || $linhaFinal < 0 || $linhaFinal >= 5 || $colunaFinal >= 5 || $colunaFinal < 0){ 
  echo "Coordenadas inválidas!";
  exit;
}

if($matriz[$linhaInicial][$colunaInicial] === 1 && $matriz[$linhaMeio][$colunaMeio] === 1 && $matriz[$linhaFinal][$colunaFinal] === 0 && abs($colunaInicial - $colunaFinal) === 2 && $linhaFinal === $linhaInicial && abs($linhaInicial - $linhaFinal) === 2 && $colunaFinal === $colunaInicial){ // não permitir movimentos em diagonal.
  $matriz[$linhaInicial][$colunaInicial] = 0;
  $matriz[$linhaMeio][$colunaMeio] = 0;
  $matriz[$linhaFinal][$colunaFinal] = 1;
  echo "moviemento válido" . PHP_EOL;
}
else{
  echo "Movimento inválido!" . PHP_EOL;
}

for($i = 0; $i < count($matriz); $i++){
  for($j = 0; $j < count($matriz[$i]); $j++){
    echo $matriz[$i][$j] . " ";
  }
  echo PHP_EOL;
}


?>