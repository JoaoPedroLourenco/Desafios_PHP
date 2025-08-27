<?php 

$assentos =  [
    [1, 1, 1, 1, 1],
    [1, 0, 0, 1, 1],
    [1, 1, 1, 1, 0],
    [0, 1, 1, 1, 1],
    [1, 1, 1, 1, 1] 
];

$vazio = 0;

$posicoes = [
    'linha' => [],
    'coluna' => [],
];


for ($i = 0; $i < count($assentos); $i++) {
    for ($j = 0; $j < count($assentos[$i]); $j++) {
        echo " " . $assentos[$i][$j] . " ";
        if ($assentos[$i][$j] == 0) {
            $vazio++;
            array_push($posicoes['linha'], $i);
            array_push($posicoes['coluna'], $j);
        }
    }
    echo PHP_EOL;
}

echo $vazio . PHP_EOL;

// foreach($posicoes as $tipo => $linha){
//     echo $tipo . " " . implode(",",$linha) . PHP_EOL;
// }

echo $posicoes['linha'][0] . " , " . $posicoes['coluna'][0];

?>