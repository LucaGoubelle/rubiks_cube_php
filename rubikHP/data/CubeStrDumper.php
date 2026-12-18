<?php

require_once "Cube.php";

class CubeStrDumper {
    private $hmap;

    public function __construct(){
        $this->hmap = [
            "green" => "G",
            "blue" => "B",
            "red" => "R",
            "orange" => "O",
            "white" => "W",
            "yellow" => "Y",
        ];
    }

    private function dumpFace(array $face): string {
        $content = [];
        foreach($face as $row)
            foreach($row as $elem)
                array_push($content, 
                    (array_key_exists($elem, $this->hmap)) ? $this->hmap[$elem] : "?");
        return implode("", $content);
    }

    public function dump(Cube $cube): string {
        $content = [];
        array_push($content, $this->dumpFace($cube->back) . "_");
        array_push($content, $this->dumpFace($cube->up) . "_");
        array_push($content, $this->dumpFace($cube->front) . "_");
        array_push($content, $this->dumpFace($cube->left) . "_");
        array_push($content, $this->dumpFace($cube->right) . "_");
        array_push($content, $this->dumpFace($cube->down));
        return implode("", $content);
    }
    
}

?>