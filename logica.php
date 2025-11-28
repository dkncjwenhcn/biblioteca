<?php

$libros = $_POST["libros"];
$dias = $_POST["dias"];

$base = 5 * $libros;
$recargo = ($dias * 2) * $libros;
$total = $base + $recargo;

if ($dias == 0) {
    $descuento = $total * 0.20;
    $total = $total - $descuento;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body class="bg-biblio">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <h1 class="text-center titulo-hollow mb-4">Resultado</h1>

                <div class="card card-biblioteca p-4">

                    <h3 class="mb-3">Total: $<?php echo $total; ?></h3>

                    <a href="index.php" class="btn btn-biblio w-100 mt-3">Volver</a>

                </div>

            </div>
        </div>
    </div>

</body>
</html>
