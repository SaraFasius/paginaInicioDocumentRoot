<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);


//Declaro un array con los seis lenguajes
$lenguajes=[
        "PHP" => [
                'anyo' => "1995",
                'descripcion' =>" Desarrollo web en el servidor",
                'img'=>"img/php.svg",
                'url'=> "https://www.php.net"
        ],
        "Java"=>[
                'anyo' => "1995",
                'descripcion' =>" Aplicaciones multiplataforma",
                'img'=>"img/java.svg",
                'url'=> "https://www.java.com"
        ],
         "Python"=>[
                 'anyo' => "1991",
                 'descripcion' =>" Inteligencia artificial y automatización",
                 'img'=>"img/python.svg",
                 'url'=> "https://www.python.com"
         ],
        "JavaScript"=>[
                'anyo' => "1995",
                'descripcion' =>" Aplicaciones web interactivas",
                'img'=>"img/javascript.svg",
                'url'=> "https://developer.mozilla.org/es/docs/Web/JavaScript"
        ],
        "C"=>[
                'anyo' => "1972",
                'descripcion' =>" Programación de sistemas",
                'img'=>"img/c.svg",
                'url'=> "https://www.open-std.org/jtc1/sc22/wg14/"
        ],
        "Kotlin"=>[
                'anyo' => "2011",
                'descripcion' =>" Aplicaciones Android y multiplataforma",
                'img'=>"img/kotlin.svg",
                'url'=> "https://www.kotlinlang.org"
        ],
];
// $numeroLenguajes=count($lenguajes);
$numeroLenguajes=count($lenguajes);

//Generamos las diferentes tarjetas de los lenguajes
$htmlTarjetasLenguajes="";
foreach ($lenguajes as $lenguaje =>$datosLenguaje) {
    $htmlTarjetasLenguajes.=<<<HTML
        <div class="col-4">
                <div class="card h-100">
                    <img src="{$datosLenguaje['img']}"
                         alt="{$lenguaje}"
                         class="card-img-top w-25 mx-auto mt-3">
                    <div class="card-body text-center d-flex flex-column">
                        <h3 class="card-title">{$lenguaje}</h3>
                        <p class="card-text text-secondary">
                            Año de aparición: {$datosLenguaje['anyo']}
                        </p>
                        <p class="card-text">
                            {$datosLenguaje['descripcion']}
                        </p>
                        <a href="{$datosLenguaje['url']}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-primary mt-auto">
                            Página oficial
                        </a>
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
    <title>Catálogo de lenguajes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<!-- Presentación de resultados (Output) -->

<div class="container mt-4">

    <h1>Catálogo de lenguajes de programación</h1>

    <p>Tenemos <?=$numeroLenguajes?> lenguajes en nuestro catálogo.</p>

    <hr>

    <div class="row g-3">
        <?=$htmlTarjetasLenguajes?>
    </div>

</body>
</html>