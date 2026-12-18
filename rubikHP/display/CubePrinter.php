<?php

require_once "rubikHP/display/AnsiColor.php";
require_once "rubikHP/data/Cube.php";

class CubePrinter {
    private $hmap;

    public function __construct() {
        $this->hmap = [
            "yellow" => AnsiColors::$yellow,
            "blue" => AnsiColors::$blue,
            "white" => AnsiColors::$white,
            "red" => AnsiColors::$red,
            "orange" => AnsiColors::$magenta,
            "green" => AnsiColors::$green
        ];
    }

    public function print(Cube $cube): void {
        $content = [];
        foreach($cube->up as $row)
            array_push($content, $this->rowUpDown($row));
        for($i = 0; $i<count($cube->front); $i++) 
            array_push($content, $this->rowLFRB(
                $cube->left[$i], 
                $cube->front[$i], 
                $cube->right[$i], 
                $cube->back[$i]
            ));
        foreach($cube->down as $row) 
            array_push($content, $this->rowUpDown($row));
        array_push($content, "\n");
        echo implode("", $content);
    }

    private function rowUpDown(array $row): string {
        $content = [];
        for($i = 0; $i < count($row); $i++) 
            array_push($content, " ");
        foreach($row as $element) 
            array_push($content, $this->hmap[$element]);
        array_push($content, "\n");
        return implode("", $content);
    }

    private function rowLFRB(array $rowL, array $rowF, array $rowR, array $rowB): string {
        $content = [];
        foreach($rowL as $element) array_push($content, $this->hmap[$element]);
        foreach($rowF as $element) array_push($content, $this->hmap[$element]);
        foreach($rowR as $element) array_push($content, $this->hmap[$element]);
        foreach($rowB as $element) array_push($content, $this->hmap[$element]);
        array_push($content, "\n");
        return implode("", $content);
    }
    
}

?>