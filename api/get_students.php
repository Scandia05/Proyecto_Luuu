<?php
// Inicia la sesión para poder acceder a las variables de sesión.
session_start();

// Establece la cabecera para indicar que la respuesta será en formato JSON.
header('Content-Type: application/json');

// Medida de seguridad: Verifica si el usuario ha iniciado sesión y si tiene el rol de 'administrador'.
// Si no cumple las condiciones, detiene la ejecución y envía un mensaje de error.
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'administrador') {
    echo json_encode(['success' => false, 'message' => 'Acceso no autorizado.']);
    exit;
}

// Incluye el archivo de configuración de la base de datos para obtener la conexión ($pdo).
require_once '../config/db.php';

try {
    // Prepara la consulta SQL para obtener los datos de los estudiantes.
    // Se unen las tablas 'users', 'students' y 'careers' para obtener toda la información necesaria.
    $query = "
        SELECT 
            u.full_name, 
            u.email, 
            s.payment_status,
            c.name as career_name
        FROM users u
        JOIN students s ON u.id = s.user_id
        LEFT JOIN careers c ON s.career_id = c.id
        WHERE u.role = 'estudiante'
        ORDER BY u.full_name
    ";
    
    // Ejecuta la consulta.
    $stmt = $pdo->query($query);
    // Obtiene todos los resultados como un array asociativo.
    $students = $stmt->fetchAll();

    // Envía la respuesta en formato JSON con los datos de los estudiantes.
    echo json_encode(['success' => true, 'students' => $students]);

} catch (PDOException $e) {
    // Si ocurre un error durante la consulta a la base de datos, se captura la excepción.
    // Se envía una respuesta de error en formato JSON.
    // En un entorno real, sería bueno registrar el error: error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error al consultar la base de datos.']);
}
?>

