<?php
require_once 'conexion.php';

$query = "SELECT id_estudiantes, nombres, apellido_paterno, apellido_materno, ci, direccion, rude, fecha_de_nacimiento FROM estudiantes ORDER BY id_estudiantes ASC";
$resultado = mysqli_query($conectar, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Estudiantes</title>
    <link rel="stylesheet" href="misestilos.css">
</head>
<body>
    <h2>Listado de Estudiantes</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombres</th>
            <th>Paterno</th>
            <th>Materno</th>
            <th>CI</th>
            <th>Dirección</th>
            <th>RUDE</th>
            <th>Fecha Nac.</th>
        </tr>
        <?php
        while($fila = mysqli_fetch_assoc($resultado)){
            echo "<tr>";
            echo "<td>".$fila['id_estudiantes']."</td>";
            echo "<td>".$fila['nombres']."</td>";
            echo "<td>".$fila['apellido_paterno']."</td>";
            echo "<td>".$fila['apellido_materno']."</td>";
            echo "<td>".$fila['ci']."</td>";
            echo "<td>".$fila['direccion']."</td>";
            echo "<td>".$fila['rude']."</td>";
            echo "<td>".$fila['fecha_de_nacimiento']."</td>";
            echo "</tr>";
        }
        ?>
    </table>
    <br>
    <a href="index.php">Volver al Inicio</a>
</body>
</html>