<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multa Biblioteca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body class="bg-biblio">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <h1 class="text-center titulo-hollow mb-3">Multa Biblioteca</h1>

                <p class="text-center leyenda">
                    Este contador ayudara a saber cuanto debes pagar por devolver libros tarde,
                    solo escribe cuantos libros entregaste despues de la fecha y cuantos dias pasaron 
                    si devolviste todo el mismo dia, recibiras un descuento especial de; 20%
                </p>

                <div class="card card-biblioteca p-4">

                    <form action="logica.php" method="POST">

                        <div class="mb-3">
                            <label for="libros" class="form-label">Cantidad libros atrasados:</label>
                            <input type="number" id="libros" name="libros" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="dias" class="form-label">Dias retraso:</label>
                            <input type="number" id="dias" name="dias" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-biblio w-100 mt-3">Calcular Multa</button>

                    </form>

                </div>

            </div>
        </div>
    </div>

</body>
</html>

