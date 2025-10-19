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
    // Contar total de estudiantes
    $stmt_students = $pdo->query("SELECT COUNT(id) as total FROM users WHERE role = 'estudiante'");
    $total_students = $stmt_students->fetchColumn();

    // Contar total de profesores
    $stmt_teachers = $pdo->query("SELECT COUNT(id) as total FROM users WHERE role = 'profesor'");
    $total_teachers = $stmt_teachers->fetchColumn();

    // Contar pagos pendientes
    $stmt_pending = $pdo->query("SELECT COUNT(user_id) as total FROM students WHERE payment_status = 'pendiente'");
    $pending_payments = $stmt_pending->fetchColumn();

    // Contar total de cursos/materias
    $stmt_subjects = $pdo->query("SELECT COUNT(id) as total FROM subjects");
    $total_courses = $stmt_subjects->fetchColumn();

    $stats = [
        'total_students' => $total_students,
        'total_teachers' => $total_teachers,
        'pending_payments' => $pending_payments,
        'total_courses' => $total_courses
    ];

    echo json_encode(['success' => true, 'stats' => $stats]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error al consultar la base de datos para las estadísticas.']);
}
?>
