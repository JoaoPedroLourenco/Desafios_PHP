<?php

$labirinto = [ 
  [1, 0, 1, 1],
  [1, 0, 0, 1],
  [1, "S", 0, "E"],
  [1, 1, 1, 1] 
];

$tamanho = count($labirinto);
$posicaoS = null;

// encontrar "S" para inciar com ele.
foreach($labirinto as $indiceLinha => $linha){
  if(in_array("S", $linha)){
    $indice = array_search("S", $linha);
    $posicaoS = [$indiceLinha, $indice];
  }
}

echo $posicaoS[0] . $posicaoS[1];

?>