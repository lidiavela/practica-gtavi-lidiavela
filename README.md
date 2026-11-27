

Se ha modificado en el docker compose, el nombre del contenedor a practica-gtavi-php

En el footer se ha añadido el nombre mio

En el array de personajes he añadido a otro personaje del GTA SAn Andreas, vuelve CJ

En la función generar estrellas, se ha creado una variable llamada cantidad que por defecto es 1, porque el valor de la misión mínimo es 1. Luego, mediante condicionales (if y elseif), se comprueba el valor de la dificultad recibida: si es 'Media' la cantidad pasa a ser 2, y si es 'Dificil' cambia a 3. Después, se crea una variable vacía llamada estrellas y se utiliza un bucle for que se repite según el número guardado en cantidad para ir añadiendo una estrella en cada vuelta. Finalmente, la función devuelve el texto "Dificultad: " acompañado de las estrellas generadas.   