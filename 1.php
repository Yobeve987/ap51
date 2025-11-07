<?php
    $a = $_GET['a'];
    $b = $_GET['b'];

    function diferencia_edad($a, $b){
        return abs($a - $b);
    }

    echo "La diferencia es " . diferencia_edad($a,$b);

?>