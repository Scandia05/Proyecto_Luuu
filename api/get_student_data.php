<?php
// api/get_student_data.php
session_start();
header('Content-Type: application/json');

// Proteger el endpoint: solo para estudiantes logueados
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'estudiante') {
    echo json_encode(['success' => false, 'message' => 'Acceso no autorizado.']);
    exit;
}

require_once '../config/db.php';

$student_id = $_SESSION['user_id'];
$response = ['success' => false];

try {
    // 1. Obtener información general del estudiante (carrera y estado de pago)
    $stmt_info = $pdo->prepare("
        SELECT c.name as career_name, s.payment_status
        FROM students s
        JOIN careers c ON s.career_id = c.id
        WHERE s.user_id = ?
    ");
    $stmt_info->execute([$student_id]);
    $student_info = $stmt_info->fetch();

    // 2. Obtener la lista de materias inscritas
    $stmt_subjects = $pdo->prepare("
        SELECT sub.name as subject_name
        FROM student_subjects ss
        JOIN subjects sub ON ss.subject_id = sub.id
        WHERE ss.student_user_id = ?
        ORDER BY sub.name
    ");
    $stmt_subjects->execute([$student_id]);
    $subjects = $stmt_subjects->fetchAll();

    if ($student_info) {
        $response['success'] = true;
        $response['info'] = $student_info;
        $response['subjects'] = $subjects;
    } else {
        $response['message'] = 'No se encontró información para el estudiante.';
    }

} catch (PDOException $e) {
    $response['message'] = 'Error al consultar la base de datos.';
    // error_log($e->getMessage()); // En producción, loguear el error
}

echo json_encode($response);
?>
