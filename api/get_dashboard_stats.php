<?php
// api/get_dashboard_stats.php
session_start();
header('Content-Type: application/json');

// Proteger el endpoint: solo para administradores
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'administrador') {
    echo json_encode(['success' => false, 'message' => 'Acceso no autorizado.']);
    exit;
}

require_once '../config/db.php';

try {
    // Consulta única y optimizada para obtener todas las estadísticas a la vez
    $query = "
        SELECT
            (SELECT COUNT(id) FROM users WHERE role = 'estudiante') AS total_students,
            (SELECT COUNT(id) FROM users WHERE role = 'profesor') AS total_teachers,
            (SELECT COUNT(user_id) FROM students WHERE payment_status = 'pendiente') AS pending_payments,
            (SELECT COUNT(id) FROM subjects) AS total_courses
    ";
    
    // Ejecutar la consulta y obtener la única fila de resultados
    $stmt = $pdo->query($query);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    // Enviar la respuesta JSON con las estadísticas
    echo json_encode(['success' => true, 'stats' => $stats]);

} catch (PDOException $e) {
    // Manejo de errores de la base de datos
    // En un entorno de producción, sería bueno registrar el error: error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error al consultar la base de datos para las estadísticas.']);
}
?>