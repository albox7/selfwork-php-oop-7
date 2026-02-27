<?php

require('laser.php');
require('repulser.php');
require('shield.php');
require('flight.php');

class IronManSuperHero {

	public $attacco;
	public $difesa;
	public static $count = 0;

	public function __construct( Attacco $_attacco , Difesa $_difesa ) {
		$this->attacco = $_attacco;
		$this->difesa = $_difesa;
		self::$count++;
	}

	public function IronManAttacco() {
		$this->attacco->attacco();
	}
	
	public function IronManDifesa() {
		$this->difesa->difesa();
	}

}

// Metodi di attacco = Laser, Repulser
// Metodi di difesa = Shield, Flight

$attacco_arr = [new Laser(), new Repulser()];
$difesa_arr  = [new Shield(), new Flight()];

$num_heroes = mt_rand(5, 10);
$ironman = [];


for ($i = 0; $i < $num_heroes; $i++) {

    $attacco_tool = $attacco_arr[mt_rand(0, count($attacco_arr) - 1)];
    $difesa_tool = $difesa_arr[mt_rand(0, count($difesa_arr) - 1)];

    // Istanzia un nuovo ironman con metodi random
    $ironman[$i] = new IronManSuperHero($attacco_tool, $difesa_tool);

    echo "\nIronMan #" . $i + 1 . " usa: " . get_class($attacco_tool) . " (Attacco) e " . get_class($difesa_tool) . " (Difesa) \n";
	echo "Attacco: ";
	echo $ironman[$i]->IronManAttacco();
	echo "Difesa: ";
	echo $ironman[$i]->IronManDifesa() . "\n";
}
	

echo "\n\n############ IronMan creati: " . IronManSuperHero::$count . "\n\n\n";
