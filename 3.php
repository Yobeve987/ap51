<?php
    function dameNumero(){
        return rand(1,49);
    }

    $combinacion = [];
    while (count($combinacion) < 6) {
        $n = dameNumero();

        $duplicado = false;
        foreach ($combinacion as $valor) {
            if ($valor === $n) {
                $duplicado = true;
                break;
            }
        }

        if (!$duplicado) {
            $combinacion[] = $n;
        }
    }
    echo "Combinación primitiva: " . implode(' - ', $combinacion) . "<br>";
?>