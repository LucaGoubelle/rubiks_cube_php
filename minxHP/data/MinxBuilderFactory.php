<?php
// @author: LucaGoubelle

require_once "minxHP/data/builders/KilominxBuilder.php";
require_once "minxHP/data/builders/MegaminxBuilder.php";
require_once "minxHP/data/builders/MasterKilominxBuilder.php";
require_once "minxHP/data/builders/GigaminxBuilder.php";

class MinxBuilderFactory {

    public function make(string $puzzleType) {
        switch($puzzleType){
            case "kilominx": return new KilominxBuilder();
            case "megaminx": return new MegaminxBuilder();
            case "masterKilominx": return new MasterKilominxBuilder();
            case "gigaminx": return new GigaminxBuilder();
            default: return new MegaminxBuilder();
        }
    }

}

?>