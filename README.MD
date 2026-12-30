Calculadora de Préstamos

Descripción del proyecto

La Calculadora de Préstamos es una aplicación web desarrollada en PHP que permite calcular el interés, el total a pagar y la cuota mensual de un préstamo, tomando en cuenta el monto solicitado, la tasa de interés anual y el plazo en meses.

El proyecto aplica los conceptos de Programación Orientada a Objetos (POO), mediante la creación de una clase que contiene los atributos y métodos necesarios para realizar los cálculos.

URL pública

https://calculadora-prestamos.is-best.net/

Tecnologías utilizadas

PHP: desarrollo de la lógica de programación.

HTML5: estructura de la aplicación.

CSS: diseño y estilos de la interfaz.

XAMPP: entorno de desarrollo local.

GitHub: alojamiento del código fuente.

InfinityFree: servicio de hosting gratuito para publicar la aplicación.

Funcionalidades

Ingreso del monto del préstamo.

Ingreso de la tasa de interés anual.

Selección del plazo en meses.

Validación de los datos ingresados.

Cálculo automático del interés.

Cálculo del total a pagar.

Cálculo de la cuota mensual.

Presentación de los resultados en pantalla.

Fórmulas utilizadas

La aplicación utiliza el método de interés simple.

1. Cálculo del interés:

Interés = Monto × (Tasa / 100) × (Plazo / 12)

2. Total a pagar:

Total = Monto + Interés

3. Cuota mensual:

Cuota = Total / Plazo

Programación Orientada a Objetos

El proyecto utiliza una clase llamada Prestamo, ubicada en la carpeta clases.

Esta clase contiene los siguientes atributos privados:

$monto: cantidad de dinero solicitada.

$tasaInteres: porcentaje de interés anual.

$plazo: duración del préstamo en meses.

También contiene los siguientes métodos:

calcularInteres(): calcula el interés generado.

calcularTotalPagar(): obtiene el total del préstamo.

calcularCuotaMensual(): calcula el valor de cada cuota.

obtenerResumen(): devuelve todos los resultados del cálculo.

Estructura del proyecto

calculadora_prestamos/
│
├── index.php
│
├── clases/
│   └── Prestamo.php
│
├── css/
│   └── estilos.css
│
└── README.md

Instalación local

Para ejecutar el proyecto en un entorno local, se deben seguir estos pasos:

Instalar XAMPP.

Copiar la carpeta calculadora_prestamos dentro del directorio htdocs.

Iniciar los servicios Apache desde el panel de XAMPP.

Abrir un navegador web.

Ingresar a la siguiente dirección:

http://localhost/calculadora_prestamos/

Introducir los datos del préstamo y presionar el botón para realizar el cálculo.

Publicación

La aplicación fue publicada utilizando el servicio de hosting gratuito InfinityFree.

URL de acceso:

https://calculadora-prestamos.is-best.net/ 