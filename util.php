<?php

const MENSAJE_CONSOLACION = "¡Sigue intentándolo!";
function esPremiado(int $numero, array $array): string
{
    if (array_key_exists($numero, $array)) {
        return $array[$numero];
    } else {
        return MENSAJE_CONSOLACION;
    }
}
/**
 * Obtiene los divisores de un número entero positivo.
 * @param int $numero Número sobre el que se quieren obtener los divisores.
 * @return int[] Array con los divisores del número en orden descendente.
 */
function obtenerDivisores(int $numero): array
{
    $divisores = [];
    $mitad_entera = (int) ($numero / 2);

    for ($i = $mitad_entera; $i >= 2; $i--) {
        if ($numero % $i === 0) {
            $divisores[] = $i;
        }

    }
    $divisores[] = 1;
    return $divisores;
}

function mostrarDivisores(array $divisores): void{
    echo "<ul>";
    foreach ($divisores as $divisor) {
        echo "<li>$divisor</li>";
    }
    echo "</ul>";
}