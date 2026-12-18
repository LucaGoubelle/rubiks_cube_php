<?php

require_once "rubikHP/all.php";
require_once "solverHelpers/all.php";

$printer = new CubePrinter();
$mover = new Mover();
$loader = new CubeLoader();
$dumper = new CubeDumper();

$cube = $loader->load("res/saves/cube3x3.json");
$printer->print($cube);

echo "-------------------------------------\n";

$cube = $mover->simpleMove($cube, "Dw2");
$printer->print($cube);

echo "-------------------------------------\n";

$result = $dumper->dump($cube, "res/test.json");

?>