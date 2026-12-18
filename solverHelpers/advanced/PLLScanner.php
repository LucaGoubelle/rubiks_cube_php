<?php

class PLLScanner {
    private $hmap;

    public function __construct(){
        $this->hmap = [
            "blue" => "B",
            "red" => "R",
            "orange" => "O",
            "green" => "G",
            "white" => "W",
            "yellow" => "Y"
        ];
    }

    private function scanRow($face){
        $result = [];
        foreach($face[0] as $elem)
            array_push($result, $this->hmap[$elem]);
        return implode("", $result);
    }

    public function scanPLL($cube){
        $result = [];
        array_push($result, $this->scanRow($cube->front));
        array_push($result, "_");
        array_push($result, $this->scanRow($cube->right));
        array_push($result, "_");
        array_push($result, $this->scanRow($cube->back));
        array_push($result, "_");
        array_push($result, $this->scanRow($cube->left));
        return implode("", $result);
    }
    
}

?>