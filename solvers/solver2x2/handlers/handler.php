<?php

require_once "rubikHP/moves/Mover.php";

class Handler {
    protected $mover;

    public function __construct(){
        $this->mover = new Mover();
    }

}

?>