<?php
require_once 'conexion.php'; 

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escapar datos
    $nombres = mysqli_real_escape_string($conectar, $_POST['nombres']);
    $apellido_paterno = mysqli_real_escape_string($conectar, $_POST['apellido_paterno']);
    $apellido_materno = mysqli_real_escape_string($conectar, $_POST['apellido_materno']);
    $ci = mysqli_real_escape_string($conectar, $_POST['ci']);
    $direccion = mysqli_real_escape_string($conectar, $_POST['direccion']);
    $rude = mysqli_real_escape_string($conectar, $_POST['rude']);
    $fecha_nacimiento = mysqli_real_escape_string($conectar, $_POST['fecha_de_nacimiento']);

    // Consulta SQL
    $sql = "INSERT INTO estudiantes (nombres, apellido_paterno, apellido_materno, ci, direccion, rude, fecha_de_nacimiento) 
            VALUES('$nombres', '$apellido_paterno', '$apellido_materno', '$ci', '$direccion', '$rude', '$fecha_nacimiento')";

    if (mysqli_query($conectar, $sql)) {
        echo "<p style='color:green;'>Estudiante agregado correctamente.</p>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conectar);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Estudiante</title>
    <link rel="stylesheet" href="misestilos.css">
</head>
<body>
    <h2>Adicionar Nuevo Estudiante</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <label>Nombres:</label><br>
        <input type="text" name="nombres" required><br><br>

        <label>Apellido Paterno:</label><br>
        <input type="text" name="apellido_paterno" required><br><br>

        <label>Apellido Materno:</label><br>
        <input type="text" name="apellido_materno" required><br><br>

        <label>CI:</label><br>
        <input type="text" name="ci" required><br><br>

        <label>Dirección:</label><br>
        <input type="text" name="direccion" required><br><br>

        <label>RUDE:</label><br>
        <input type="text" name="rude" required><br><br>

        <label>Fecha de Nacimiento:</label><br>
        <input type="date" name="fecha_de_nacimiento" required><br><br>

        <input type="submit" value="Adicionar Estudiante">
    </form>
    <br>
    <a href="MostarEstudiantes.php">Ver lista de Estudiantes</a>
</body>
</html>
<?php mysqli_close($conectar); ?>