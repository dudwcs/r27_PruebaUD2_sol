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


    <form>
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Números de la suerte</h4>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label for="numero" class="form-label">
                        Introduce un número:
                    </label>
                    <input type="number" class="form-control" id="numero"  min="1" max="100"
                    required>
                </div>

                <div class="mb-3">
                    <label for="operacion" class="form-label">
                        Selecciona una operación:
                    </label>
                    <select class="form-select" id="operacion"  required>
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

</html>