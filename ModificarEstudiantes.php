<?php
require_once 'conexion.php'; 

$mostrar_lista = TRUE;
$mensaje = "";

// Logica de Actualizacion
if (isset($_POST['guardar'])) {
    $id = mysqli_real_escape_string($conectar, $_POST['id_estudiantes']);
    $nombres = mysqli_real_escape_string($conectar, $_POST['nombres']);
    $apellido_paterno = mysqli_real_escape_string($conectar, $_POST['apellido_paterno']);
    $apellido_materno = mysqli_real_escape_string($conectar, $_POST['apellido_materno']);
    $ci = mysqli_real_escape_string($conectar, $_POST['ci']);
    $direccion = mysqli_real_escape_string($conectar, $_POST['direccion']);
    $rude = mysqli_real_escape_string($conectar, $_POST['rude']);
    $fecha_nac = mysqli_real_escape_string($conectar, $_POST['fecha_de_nacimiento']);

    $sql_update = "UPDATE estudiantes SET 
                   nombres='$nombres', apellido_paterno='$apellido_paterno', apellido_materno='$apellido_materno', 
                   ci='$ci', direccion='$direccion', rude='$rude', fecha_de_nacimiento='$fecha_nac' 
                   WHERE id_estudiantes='$id'";

    if (mysqli_query($conectar, $sql_update)) {
        $mensaje = "Estudiante actualizado correctamente.";
    } else {
        $mensaje = "Error al actualizar: " . mysqli_error($conectar);
    }
}

// Logica para mostrar el formulario de edicion
if (isset($_POST['modificar'])) {
    if(isset($_POST['ids']) && count($_POST['ids']) == 1) {
        $id_editar = mysqli_real_escape_string($conectar, $_POST['ids'][0]);
        $sql_buscar = "SELECT * FROM estudiantes WHERE id_estudiantes='$id_editar'";
        $resultado = mysqli_query($conectar, $sql_buscar);

        if ($estudiante = mysqli_fetch_array($resultado)) {
            $mostrar_lista = false; 
        } else {
            $mensaje = "Error al recuperar los datos.";
        }
    } else {
        $mensaje = "Por favor, seleccione un solo estudiante.";
    }        
}

$sql_lista = "SELECT * FROM estudiantes";
$consulta = mysqli_query($conectar, $sql_lista);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Estudiante</title>
    <link rel="stylesheet" href="misestilos.css">
</head>
<body>
    <h2>Modificar Estudiante</h2>

    <?php if ($mensaje): ?>
        <p style="color:blue; font-weight: bold;"><?php echo $mensaje; ?></p>
    <?php endif; ?>

    <?php if (!$mostrar_lista && isset($estudiante)): ?>
        <h3>Editar Datos del Estudiante</h3>
        <form method="post" action="ModificarEstudiantes.php">
            <input type="hidden" name="id_estudiantes" value="<?php echo $estudiante['id_estudiantes']; ?>">
            <label>Nombres:</label><br>
            <input type="text" name="nombres" value="<?php echo $estudiante['nombres']; ?>" required><br><br>
            <label>Apellido Paterno:</label><br>
            <input type="text" name="apellido_paterno" value="<?php echo $estudiante['apellido_paterno']; ?>" required><br><br>
            <label>Apellido Materno:</label><br>
            <input type="text" name="apellido_materno" value="<?php echo $estudiante['apellido_materno']; ?>" required><br><br>
            <label>CI:</label><br>
            <input type="text" name="ci" value="<?php echo $estudiante['ci']; ?>" required><br><br>
            <label>Dirección:</label><br>
            <input type="text" name="direccion" value="<?php echo $estudiante['direccion']; ?>" required><br><br>
            <label>RUDE:</label><br>
            <input type="text" name="rude" value="<?php echo $estudiante['rude']; ?>" required><br><br>
            <label>Fecha de Nacimiento:</label><br>
            <input type="date" name="fecha_de_nacimiento" value="<?php echo $estudiante['fecha_de_nacimiento']; ?>" required><br><br>
            
            <input type="submit" name="guardar" value="Guardar Cambios">
            <a href="ModificarEstudiantes.php"><button type="button">Cancelar</button></a>
        </form>
    <?php else: ?>
        <form method="post" action="ModificarEstudiantes.php">
        <table border="1">
            <tr><th>Sel</th><th>ID</th><th>Nombres</th><th>Paterno</th><th>Materno</th><th>CI</th><th>RUDE</th></tr>
            <?php
            while ($col = mysqli_fetch_array($consulta)) {
                echo "<tr>
                    <td><input type='checkbox' name='ids[]' value='".$col['id_estudiantes']."'></td>
                    <td>".$col['id_estudiantes']."</td><td>".$col['nombres']."</td>
                    <td>".$col['apellido_paterno']."</td><td>".$col['apellido_materno']."</td>
                    <td>".$col['ci']."</td><td>".$col['rude']."</td>
                </tr>";
            }
            ?>
        </table>
        <br>
        <input type="submit" name="modificar" value="Modificar Seleccionado">
        </form>
    <?php endif; ?>
    <br>
    <a href="index.php">Volver al Inicio</a>
</body>
</html>
<?php mysqli_close($conectar); ?>