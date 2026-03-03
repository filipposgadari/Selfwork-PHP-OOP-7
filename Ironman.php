<?php

// Crea la tua armatura di Ironman seguendo il modello visto a lezione, seguendo i seguenti punti:
// - metti ogni classe (abstract o no) in un file diverso, utilizzando nel file principale la funzione require()
// - crea un esercito random di Ironman
// - aggiungi un contatore di quanti Ironman hai creato



require_once('BraccioDestro.php');
require_once('BraccioSinistro.php');
require_once('Gambe.php');
require_once('Volo.php');
require_once('Razzo.php');
require_once('RaggioMortale.php');

trait Jarvis{
    public function frase(){
        echo "Lei è ineluttabile signor Stark \n";
    }
}

class Ironman{

    public static $counter = 0;
    public $id;

    public $dx;
    public $sx;
    public $gambe;

    use Jarvis;

    public function __construct(BraccioDestro $dx, BraccioSinistro $sx, Gambe $gambe){
        self::$counter++;
        $this->id = self::$counter;

        $this->dx = $dx;
        $this->sx = $sx;
        $this->gambe = $gambe;
    }

    public function dx(){
        $this->dx->dx();
    }
    public function sx(){
        $this->sx->sx();
    }
    public function gambe(){
        $this->gambe->gambe();
    }

    public function stampa(){
        echo "IronMan {$this->id} \n";
        $this->dx->dx();
        $this->sx->sx();
        $this->gambe->gambe();
    }
}
$mk1 = new Ironman(new Razzo(), new RaggioMortale(), new Volo());
$mk1->dx();
$mk1->sx();
$mk1->gambe();
$mk1->frase();

echo "Totale Ironman creati: " . Ironman::$counter . "\n";