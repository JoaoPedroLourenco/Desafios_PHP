<?php

$tabela = [ 
  [1, 9, 4],
  [7, 2, 3],
  [6, 5, 8] 
];

$numeros = [];

foreach($tabela as $linha){
  foreach($linha as $valores){
    $numeros[] = $valores;
  }
}

$numerosMaiorQue1a9 = false;

foreach($numeros as $num){
  if($num < 1 || $num > 9){
    $numerosMaiorQue1a9 = true;
  }
}

$vistos = [];
$existeNumero = false;

foreach($numeros as $valor){
  if(in_array($valor, $vistos, true)){
    $existeNumero = true;
    break;
  }
  $vistos[] = $valor;
}

if(!$existeNumero and !$numerosMaiorQue1a9){
  echo "Sudoku válido";
}
else{
  echo "Sudoku inválido";
}




?>