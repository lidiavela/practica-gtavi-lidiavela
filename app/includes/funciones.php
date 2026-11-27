<?php

/**
 * Calcula la recompensa total de un array de misiones.
 * @param array $listaMisiones Array de misiones (cada una con clave 'recompensa').
 * @return int Suma total de recompensas.
 */
function calcularRecompensaTotal(array $listaMisiones): int {
    $total = 0;
    foreach ($listaMisiones as $mision) {
        $total += $mision['recompensa'];
    }
    return $total;
}

/**
 * Filtra misiones por dificultad.
 * @param array $listaMisiones Array completo de misiones.
 * @param string $dificultad Dificultad a filtrar ('Fácil', 'Media', 'Difícil').
 * @return array Subarray con las misiones que coinciden.
 */
function filtrarPorDificultad(array $listaMisiones, string $dificultad): array {
    $resultado = [];
    foreach ($listaMisiones as $mision) {
        if ($mision['dificultad'] === $dificultad) {
            $resultado[] = $mision;
        }
    }
    return $resultado;
}

/**
 * Genera un saludo personalizado para el agente.
 * @param string $nombre Nombre del personaje.
 * @return string Mensaje de bienvenida.
 */
function saludarAgente(string $nombre): string {
    return "Agente <strong>" . htmlspecialchars($nombre) . "</strong>, bienvenido a " . CIUDAD . ".";
}


/**
 * Genera estrellas (cadena de texto) según la dificultad
 * @param string $dificultad Nivel de dificultad ('Fácil','Media','Dificil').
 * @return string Devuelve un texto con la cantidad de estrellas que le corresponden a la misión
 */
function generarEstrellasDificultad (string $dificultad): string {
    $cantidad = 1;
    if ($dificultad === 'Media') {
        $cantidad = 2;}
    elseif ($dificultad === 'Difícil'){
        $cantidad= 3;
    }
    $estrellas="";
    for ($i = 0; $i < $cantidad; $i++) {
        $estrellas .= "⭐";
    }
    return "Dificultad: " . $estrellas; 
}


/**
 * Devuelve la mision con mayor recompensa recorriendo el array en caso de que haya misiones
 * @param array $listaMisiones Array de misiones (cada una con la clave 'recompensa')
 * @return array Devuelve la mision más cara o un array vacio si no hay mision
 */

function obtenerMisionMasCara (array $listaMisiones): array {
    $misionMasCara = $listaMisiones[0];
    foreach ($listaMisiones as $mision){
        if ($mision['recompensa']> $misionMasCara['recompensa']){
            $misionMasCara = $mision;
        }
    }
    return $misionMasCara; 
}




?>