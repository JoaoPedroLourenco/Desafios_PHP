<?php

$matriz = [ 
  [1, 2, 3],       
  [4, 5, 6],
  [7, 8, 9] 
];

$tamanho = count($matriz);
$matrizInvertida = [
  [0,0,0],       
  [0,0,0],
  [0,0,0] 
];

echo "Matriz inicial: " . PHP_EOL;
for($i = 0; $i < $tamanho; $i++){
  for($j = 0; $j < $tamanho; $j++){
    echo $matriz[$i][$j] . ",";
    $matrizInvertida[$j][$tamanho - 1 - $i] = $matriz[$i][$j]; 
  }
  echo PHP_EOL;
}

echo "Matriz rotacionada 90°: " . PHP_EOL;
foreach($matrizInvertida as $linha){
  echo implode(",",$linha) . PHP_EOL;
}
?>