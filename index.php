<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba UD2 26-27</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body class="container">


    <h1>Prueba UD2 26-27</h1>


    <form method="post">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Números de la suerte</h4>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label for="numero" class="form-label">
                        Introduce un número:
                    </label>
                    <input type="number" class="form-control" id="numero" name="numero"  min="1" max="100"
                    required>
                </div>

                <div class="mb-3">
                    <label for="operacion" class="form-label">
                        Selecciona una operación:
                    </label>
                    <select class="form-select" id="operacion" name="operacion" required>
                        <option value="" selected disabled>
                            Selecciona una opción
                        </option>
                        <option value="suerte">
                            Comprobar si es un número de la suerte
                        </option>
                        <option value="divisores">
                            Calcular sus divisores
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Procesar
                </button>
            </div>
        </div>
    </form>
</body>
<?php
ini_set("display_errors", 1);
require_once "util.php";

$arraySuerte = ["1" => "Great", "3" => "Keep calm and carry on"];

if(isset($_POST['numero'], $_POST['operacion'])) {
    $numero = (int) $_POST['numero'];
    $operacion = $_POST['operacion'];

    switch ($operacion) {
        case "suerte":
            $resultado = esPremiado($numero, $arraySuerte);
            echo "<p>Resultado: $resultado</p>";
            break;
        case "divisores":
            $divisores = obtenerDivisores($numero);
            echo "<p>Divisores de $numero:</p>";
            mostrarDivisores($divisores);
            break;
        default:
            echo "<p>Operación no válida.</p>";
    }   

   
}   


?>

</html>