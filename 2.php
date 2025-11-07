<?php
    $numero = rand(1,10);
    function numero_romano($numero): string {
        $map = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
        ];  
        return $map[$numero];
    }
    echo "Numero: $numero - Romano: " . numero_romano($numero);
?>