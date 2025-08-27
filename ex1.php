<?php

$matriz = [
    [2, 5, 3],
    [1, 0, 4],
    [7, 2, 1]
];

$maiorNumero = 0;
$totalItens = 0;
$indice = 0;
$indice2 = 0;


foreach($matriz as $linha){
    foreach($linha as $valor){
        echo str_pad($valor, 3, " ", STR_PAD_LEFT);
        $totalItens += $valor;
        if($valor > $maiorNumero){
            $maiorNumero = $valor;
            $indice = array_search($linha, $matriz) + 1;
            $indice2 = array_search($valor, $linha) + 1;
        }
    };
    echo PHP_EOL;
};

echo "Total de produtos: " . $totalItens . PHP_EOL;
echo "O maior número na pratileira é: " . $maiorNumero . " Presente no índice: " . "($indice, $indice2)" . PHP_EOL;
?>