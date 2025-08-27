<?php 

$assentos =  [
    [1, 1, 1, 1, 1],
    [1, 0, 0, 1, 1],
    [1, 1, 1, 1, 0],
    [0, 1, 1, 1, 1],
    [1, 1, 1, 1, 1] 
];

$vazio = 0;
$encontrou = false;

$lVago = 0;
$cVago = 0;

for ($i = 0; $i < count($assentos); $i++) {
    for ($j = 0; $j < count($assentos[$i]); $j++) {
        if ($assentos[$i][$j] == 0) {
            $vazio++;
        }
        if ($assentos[$i][$j] == 0 and !$encontrou) { # DIFERENTE DE VALOR CONTRARIO
            $lVago = $i;
            $cVago = $j;
            $encontrou = true;
        }
    }
}

echo "Lugares disponíveis: " . $vazio . PHP_EOL;
echo "Primeiro lugar vazio: ($lVago,$cVago)";

// foreach($posicoes as $tipo => $linha){
//     echo $tipo . " " . implode(",",$linha) . PHP_EOL;
// }

// echo $posicoes['linha'][0] . " , " . $posicoes['coluna'][0];

?>