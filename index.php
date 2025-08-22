<?php
require_once "libroServicio.php";
$servicio = new libroServicio();

// Crear un libro
$libro = new Libro("Encuentra tu persona vitamina", "Marian Rojas Estapé", "Autoayuda");
$idLibro = $servicio->agregarLibro($libro);

$libros = $servicio->obtenerLibros(); // <-- debe retornar un array (fetchAll)


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca con Reseñas</title>
</head>
<body>
    <h1>📚 Biblioteca</h1>
    <?php if (!empty($libros)): ?>
        <?php foreach ($libros as $fila): ?>
            <h2><?= htmlspecialchars($fila['titulo'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p><b>Autor:</b> <?= htmlspecialchars($fila['autor'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php if (isset($fila['categoria'])): ?>
                <p><b>Categoría:</b> <?= htmlspecialchars($fila['categoria'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <hr>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No hay libros.</p>
    <?php endif; ?>
</body>
</html>
