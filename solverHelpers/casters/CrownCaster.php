<?php

class CrownCaster {
    
    public function cast($crown){
        $result = [];
        foreach($crown as $row){
            foreach($row as $elem)
                array_push($result, ($elem=="yellow") ? "1" : "0");
            array_push($result, "_"); 
        }
        return implode("", $result);
    }
    
}

?>