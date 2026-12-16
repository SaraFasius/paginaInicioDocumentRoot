<?php
//Declaro un array con los seis lenguajes
$lenguajes=[
    "PHP" => 1995,
    "Java" => 1995,
    "Python" => 1991,
    "JavaScript" => 1995,
    "C" => 1972,
    "Kotlin" => 2011
];
// $numeroLenguajes=count($lenguajes);
$numeroLenguajes=sizeof($lenguajes);

//Generamos las diferentes tarjetas de los lenguajes
$htmlTarjetasLenguajes="";
$anio_actual = (int) date("Y");

foreach ($lenguajes as $lenguaje => $year) {
    $yearAparicion=$anio_actual - $year;
    $htmlTarjetasLenguajes.=<<<HTML
    <div class="col-4">
        <div class="card">
          <div class="card-body text-center">
            <div class="display-6 text-primary">&lt;/&gt;</div>
            <h3 class="card-title">$lenguaje</h3>
            <p style="color: grey">Año de aparición</p>
            <h4>$year</h4>
            <p style="color: grey"> Hace $yearAparicion años</p>
            
          </div>
        </div>
      </div>  
    HTML;
}




?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Mi catálogo de lenguajes</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    </head>

    <body class="bg-light">
        <!-- Presentación de resultados (Output) -->
        <div class="container mt-4">
            <h1>Lenguajes de programación</h1>
            <p>Tenemos <?=$numeroLenguajes?> lenguajes en nuestro catálogo.</p>
            <hr>
            <div class="row g-3">
                <?=$htmlTarjetasLenguajes?>

            </div>
        </div>
    </body>
</html>