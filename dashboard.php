<?php
session_start();

// Proteger la página. Si el usuario no está logueado, redirigir al login.
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Información del usuario desde la sesión
$userName = $_SESSION['user_name'];
$userRole = $_SESSION['user_role'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Gestión Educativa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- Barra de Navegación Superior -->
    <nav class="bg-white shadow-md fixed top-0 left-0 right-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-school text-2xl text-blue-600"></i>
                    <span class="ml-3 font-bold text-xl text-gray-800">Portal Educativo</span>
                </div>
                <div class="flex items-center">
                    <div class="flex flex-col items-end mr-4">
                        <span class="font-semibold text-gray-800"><?php echo htmlspecialchars($userName); ?></span>
                        <span class="text-sm text-gray-500 capitalize"><?php echo htmlspecialchars($userRole); ?></span>
                    </div>
                    <a href="logout.php" title="Cerrar Sesión" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="max-w-7xl mx-auto pt-24 pb-12 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-xl p-6 md:p-8">
            <!-- Título del Panel -->
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 border-b border-gray-200 pb-4 mb-6">
                Panel de <?php echo htmlspecialchars(ucfirst($userRole)); ?>
            </h1>

            <!-- Contenido dinámico según el rol -->
            <div class="mt-6">
                <?php
                // Cargar la vista correspondiente al rol del usuario
                switch ($userRole) {
                    case 'administrador':
                        include 'views/admin_view.php';
                        break;
                    case 'profesor':
                        include 'views/teacher_view.php';
                        break;
                    case 'estudiante':
                        include 'views/student_view.php';
                        break;
                    default:
                        echo "<p class='text-red-500'>Error: Rol de usuario no reconocido.</p>";
                        break;
                }
                ?>
            </div>
        </div>
    </main>

    <!-- Cargar scripts específicos del rol -->
    <?php if ($userRole === 'administrador'): ?>
        <script src="js/admin.js"></script>
    <?php elseif ($userRole === 'estudiante'): ?>
        <script src="js/student.js"></script>
    <?php elseif ($userRole === 'profesor'): ?>
        <script src="js/teacher.js"></script>
    <?php endif; ?>

</body>
</html>

