<?php
include 'config.php';

$result = $conn->query("SELECT * FROM componentes");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Componentes de PC</title>
</head>
<body>
    <h1>Listado de Componentes</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Precio (€)</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['tipo'] ?></td>
            <td><?= $row['precio'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
