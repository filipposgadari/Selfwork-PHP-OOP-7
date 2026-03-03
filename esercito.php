<?php

require_once('Razzo.php');
require_once('Raggiomortale.php');
require_once('Volo.php');
require_once('Ironman.php');

$quantita = rand(3, 6);
$esercito = [];

for ($i=0; $i < $quantita; $i++) { 
    $esercito[] = new Ironman(new Razzo(), new RaggioMortale(), new Volo());
}

foreach ($esercito as $mk){
    $mk->stampa();
    $mk->frase();
}