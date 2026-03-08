<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestión de Estudiantes</title>
    <link rel="stylesheet" href="misestilos.css">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>Menú Principal</h2>
            <p>Control Académico</p>
        </div>
        <nav>
            <ul class="sidebar-nav">
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> Inicio</a></li>
                <li><a href="MostarEstudiantes.php"><i class="fas fa-list"></i> Ver Estudiantes</a></li>
                <li><a href="AgregarEstudiantes.php"><i class="fas fa-user-plus"></i> Añadir Estudiante</a></li>
                <li><a href="ModificarEstudiantes.php"><i class="fas fa-edit"></i> Modificar Estudiante</a></li>
                <li><a href="EliminarEstudiantes.php"><i class="fas fa-trash-alt"></i> Eliminar Estudiante</a></li>
                <li><a href="login.php?logout=1" class="boton_salir"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
            </ul>
        </nav>
    </aside>

    <main class="main-content">
        <div class="header">
            <div><h1><i class="fas fa-graduation-cap"></i> Dashboard Académico</h1></div>
            <div class="header-info">
                <p><strong>Bienvenido al Sistema</strong></p>
                <p>Gestión Integral de Estudiantes</p>
            </div>
        </div>

        <h2 class="cards-title">Acciones Rápidas</h2>
        <div class="cards-container">
            <a href="MostarEstudiantes.php" class="card">
                <div class="card-icon"><i class="fas fa-list"></i></div>
                <h3 class="card-title">Ver Estudiantes</h3>
                <p class="card-description">Lista completa de todos los estudiantes registrados.</p>
            </a>
            <a href="AgregarEstudiantes.php" class="card">
                <div class="card-icon"><i class="fas fa-user-plus"></i></div>
                <h3 class="card-title">Añadir Estudiante</h3>
                <p class="card-description">Registra a un nuevo alumno en el sistema.</p>
            </a>
            <a href="ModificarEstudiantes.php" class="card">
                <div class="card-icon"><i class="fas fa-edit"></i></div>
                <h3 class="card-title">Modificar Estudiante</h3>
                <p class="card-description">Edita los datos personales o académicos.</p>
            </a>
            <a href="EliminarEstudiantes.php" class="card">
                <div class="card-icon"><i class="fas fa-trash-alt"></i></div>
                <h3 class="card-title">Eliminar Estudiante</h3>
                <p class="card-description">Elimina registros de estudiantes del sistema.</p>
            </a>
        </div>

        <div class="footer">
            <p>&copy; 2026 Sistema de Gestión de Estudiantes. Todos los derechos reservados.</p>
        </div>
    </main>
</body>
</html>