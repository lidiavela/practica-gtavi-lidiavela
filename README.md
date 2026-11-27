# Práctica Guiada de PHP: Los Santos Online (GTA VI):

## Enlace al repositorio GitHub:
https://github.com/lidiavela/practica-gtavi-lidiavela/tree/main

## Resumen de la práctica
En esta práctica se ha realizado una aplicación web en PHP con temática de GTA VI. Esta aplicación nos permite registrar un personaje introduciéndolo como texto, elegir la dificultad de la misión y un protagonista en una lista desplegable, y tras enviar el formulario, se pueden ver las misiones asignadas con su recompensa total.

El funcionamiento se organiza en tres páginas:
1. En index.php, el usuario introduce los datos y realiza las selecciones en el formulario, que se envía por POST.
2. En procesar.php, se recogen y se validan los datos que el usuario ha introducido y se redirigen a resultados.php.
3. En resultados.php, se reciben los datos por GET y se muestran los resultados al usuario.
Para recoger, procesar y mostrar los datos e se utilizan variables, arrays y funciones repartidos en otros ficheros

**Estructura de carpetas**
* docker-compose.yml: Archivo para levantar el contenedor con el servidor web en el puerto 8080 y las variables de entorno.
* .vscode/launch.json: Configuración base de VS Code preparada para el entorno de PHP en Docker.
* img: Carpeta donde se encuentran las capturas de las evidencias de las mejoras y cambios. 
* app/: Carpeta donde está el código web que lee el servidor:
  * index.php: Formulario principal donde el usuario selecciona e introduce datos.
  * procesar.php: Recibe, valida y redirige los datos introducidos.
  * resultados.php: Muestra los datos procesados al usuario.
  * includes/: Carpeta donde 
    * config.php: Se encuentran las constantes de configuración (ciudad, versión, moneda, año) y la variable del nombre de la aplicación.
    * datos.php: Se encuentran los arrays con las misiones, los personajes y las dificultades.
    * funciones.php: Se encuentran las funciones para calcular la recompensa total, filtrar por dificultad, saludar al agente y generar las estrellas según la dificultad.
    * header.php: Se encuentra la cabecera HTML común, con los estilos y el título.
    * footer.php: Se encuentra el pie de página común, con el año y el enlace de vuelta al inicio.

## Elementos no realizados:
Ninguno he realizado todos los apartados de la práctica, y las 5 mejoras propuestas. Aunque si es cierto que han habido mejoras que me han costado más, la de obtener la misión más cara y la de ordenar las misiones por recompensa, han requerido más trabajo porque tuve que profundizar más en el código, y pensar en la lógica antes de elaborarlas.

## Problemas encontrados y su solución:
### Problema 1: función de las estrellas.
Al sacar el código de las estrellas a una función tuve varios fallos:
- De sintaxis, me deje un punto y coma y puse una llave de más al cerrar un elsif.
- Me pintaba una única estrella al principio.
- Al intentar arreglarlo llamando a la función desde el HTML con generarEstrellasDificultad ($dificultad), no devolvía nada o me daba error.

Lo detecté probando la página en el navegador:
- Solo salía una estrella porque dentro de los if de la función seguía usando $mision['dificultad'] en vez de $dificultad.
- Al llamar la función en el HTML con $dificultad (pensando que tenía que llamarse igual que el parámetros), fallaba porque en ese archivo esa variable no existía, allí los datos estaban dentro del bucle foreach, en el array $mision.

Lo solucione de la siguiente forma:
- Dentro de la función cambié $mision['dificultad'] por $dificultad, que es el parámetro que recibe dentro.
- Corregí la sintaxis, quité la llave sobreante, puse el punto y coma que faltaba y separé la varuable que cuenta las estrellas ($cantidad) de la que guarda el texto ($estrellas).
- En el HTML llamé a la función pasándole $mision['dificultad'], ya que así obtengo el dato real de cada misión y se lo envío al parámetro $dificultad de la función.

### Problema 2: ordenación con usort().
Al principio me costó entender la lógica de usort() y quería crear una nueva función aparte para ordenar las misiones, en lugar de aprovechar la que ofrece usort().
Revisando el código caí que el array $misionesFiltradas ya recogía las misiones que necesitaba mostrar, así que no hacía falta construir nada nuevo, únicamente había que pasárselo a la función de ordenación.
Lo solucioné pasando el array $misionesFiltradas a la función que ordena con usort(), que incluye una función de comparación que compara las recompensas de dos misiones con el operador <=>, al intercambiar los operandos, el orden es de mayor a menor.

## Agregar detalle:
Se copio el código dentro del for, en resultados.php
<img src="img\detalleinsertarestrella.png" width="100%"/>

## Mejoras realizadas:
1. **Función generarEstrellas($dificultad)**: devuelve una cadena de emojis de estrellas según la dificultad y sustituye al for que estaba directamente en resultados.php
<img src="img\mejora1.png" width="100%"/>
2. **Nuevo personaje**: se le añadió 'JC'=> 'Carl Johnson', personaje del GTA San Andreas (mi juego favorito de la saga) al array de $personajes en datos.php. Aparece automáticamente en el menú de selección del formulario sin tocar index.php, porque lo genera con un foreach sobre el array.
<img src="img\mejora2.png" width="100%"/>
3. **Función obtenerMisionMasCara($misiones)**: recibe el array de $misionesFiltradas y devuelve la que tiene la recompensa más alta, para ello recorre el array con un foreach, guarda en una variable la misión más cara encontrada hasta el momento y la sustituye cada vez que encuentra otra superior. Esta misión se muestra en resultados.php en el resumen económico.
<img src="img\mejora3.png" width="100%"/>
4. **Campo de texto comentario**: se creó la variable $comentario, se añadió el campo al formulario de index.php y se mostró en resultados.php. En procesar.php se recoge con $_POST. Al mostrarlo se escapa con htmlspecialchars() para que cualquier código se muestre como texto y no se ejecute, evitando que se introduzca código malicioso.
<img src="img\mejora4.png" width="100%"/>
5. **Ordenar con usort()**: antes de mostrar las misiones, se ordenan por recompensa de mayor a menor con la función usort(), que recibe el array $misionesFiltradas y una función de comparación que decide qué misión va antes. En esta se comparan las recompensas de dos misiones con el operador <=> y se invierte el orden para que sea descendente.
<img src="img\mejora5.png" width="100%"/>


## Elementos destacables del desarrollo
- Arquitectura del entorno, la lógica (funciones.php), los datos (datos.php), la configuración (config.php), y las plantillas (header.php, footer.php) están separadas de las páginas. Es fácil de manipular e intuitivo a la hora de modificar el código.
- Formularios dinámicos, no se necesita escribir todas las opciones del html del formulario uno por uno, sino que teniendo una estructura de datos (arrays de $personajes, $dificultad de datos.php), los desplegables se generan automáticamente, así para añadir un personaje o dificultad solo hay que modificar el array sin tocar el HTML de index.php.
- Seguridad, aunque no hemos profundizado es interesante que toda la entrada de datos del usuario pasa por htmlspecialchars, y los datos se validan en procesar.php antes de redirigirlo.


## Conclusiones personales
Esta práctica me ha parecido bastante interesante, ya que nos ha demostrado la utilidad de los include. En otras prácticas, como el código era menor, quizá no se apreciaba tan bien su importancia, pero en esta si. Al separar la cabecera, el pie, la configuración, los datos y las funciones en ficheros distintos el código queda más ordenado, se reutiliza en varias páginas y es más fácil de mantener. 

También he investigado y he aprendido la importancia de escapar lo que introduce el usuario con htmlspecialchars(), porque sino un simple comentario podría ejecutar código en la aplicación y romperla...
