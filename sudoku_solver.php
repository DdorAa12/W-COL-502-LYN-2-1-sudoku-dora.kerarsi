<?php
//je sais que c'est un peu flou donc pour la faire courte :
//j'essaie de stocker les valeurs interdites pour chaque case
//en verifiant lesquelle separement (dans un premier temps) les quelles se trouvent 
// sur ça colone , ça ligne , ou sont carrée 
function sudoku_solver($taille, $fichier)
{
    $fichier = fopen($fichier, 'r');
    $lgt = 0;

    while (($line = fgets($fichier)) !== false) {
        $map[] = str_split(trim($line));
        $lgt = count(str_split(trim($line)));
    }
    // $slicemap = [];
    // foreach (array_slice($map, 0, 3) as $kl => $ligne) {

    //     array_slice($ligne, 0, 3);
    //     $ligne = implode($ligne);
    //     array_push($slicemap, $ligne);

    // }
    // $square = array_chunk($slicemap, $taille);
    // print_r($square);
    // echo str_replace('.' , '' , implode($square[0]));

    // $square = array_chunk($map, $taille);
    // print_r($square);
    // $mergesquare = [];

    // foreach ($square as $key => $value) {
    //     if (is_array($value)) {
    //         foreach ($value as $square) {
    //             array_push($mergesquare, ...$square);
    //         }
    //     }
    // }
    // print_r($square);

    foreach ($map as $ligne) {
        $vil = [];


        foreach ($ligne as $key => $v) {
            $vic = [];

            if (is_numeric($v)) {
                array_push($vil, $v);
            }

            foreach ($map as $col) {


                if (is_numeric($col[$key])) {
                    array_push($vic, $col[$key]);
                }


            }
            echo 'valeur interdite colonne ' . PHP_EOL;
            print_r($vic);
        }


        echo 'valeur interdite ligne' . PHP_EOL;
        print_r($vil);

    }
}



sudoku_solver($argv[1], $argv[2]);