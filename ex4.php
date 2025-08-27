<?php

$array = [10,20,30,40,50];
$x = 30;

$existeNumero = false;

for($i = 1; $i < count($array); $i++){
  if($array[$i] == $x){
    $existeNumero = true;
    $index = $i + 1;
    break;
  }
}

// foreach($array as $valor){
//   if($valor == $x){
//     $existeNumero = true;
//     $index = array_search($valor, $array) + 1;
//   }
// }

if($existeNumero){
  echo "Encontrado na posição: " . $index;
}
else{
  echo "Valor não encontrado!";
}

?>