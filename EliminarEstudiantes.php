<?php
require_once 'conexion.php';

// Logica para eliminar registros
if (isset($_POST['eliminar']) && isset($_POST['ids'])) {
    $ids_a_eliminar = $_POST['ids'];
    if (!empty($ids_a_eliminar)) {
        // Convertimos a enteros para seguridad
        $ids_seguros = array_map('intval', $ids_a_eliminar);
        $lista_ids = implode(',', $ids_seguros);

        $sql_delete = "DELETE FROM estudiantes WHERE id_estudiantes IN ($lista_ids)";

        if (mysqli_query($conectar, $sql_delete)) {
            echo "<p style='color:red;'>Estudiantes eliminados correctamente.</p>";
        } else {
            echo "Error al eliminar: " . mysqli_error($conectar);
        }
    }
}

// Consulta para mostrar la lista
$sql_lista = "SELECT * FROM estudiantes";
$consulta = mysqli_query($conectar, $sql_lista);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Estudiantes</title>
    <link rel="stylesheet" href="misestilos.css">
    <script>
        function seleccionarTodos(source) {
            checkboxes = document.getElementsByName('ids[]');
            for(var i=0, n=checkboxes.length; i<n; i++) {
                checkboxes[i].checked = source.checked;
            }
        }
    </script>
</head>
<body>
    <h2>Eliminar Estudiantes</h2>

    <form method="post" action="EliminarEstudiantes.php">
        <table border="1">
            <tr>
                <th><input type="checkbox" onClick="seleccionarTodos(this)"></th>
                <th>ID</th>
                <th>Nombres</th>
                <th>Apellido Paterno</th>
                <th>RUDE</th>
            </tr>
            <?php
            if (mysqli_num_rows($consulta) > 0) {
                while ($col = mysqli_fetch_array($consulta)) {
                    echo "<tr>";
                    echo "<td><input type='checkbox' name='ids[]' value='".$col['id_estudiantes']."'></td>";
                    echo "<td>".$col['id_estudiantes']."</td>";
                    echo "<td>".$col['nombres']."</td>";
                    echo "<td>".$col['apellido_paterno']."</td>";
                    echo "<td>".$col['rude']."</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No hay registros.</td></tr>";
            }
            ?>
        </table>
        <br>
        <input type="submit" name="eliminar" value="Eliminar Seleccionados" 
               onclick="return confirm('¿Está seguro de eliminar estos estudiantes?');">
    </form>
    <br>
    <a href="index.php">Volver al Inicio</a>
</body>
</html>
<?php mysqli_close($conectar); ?>