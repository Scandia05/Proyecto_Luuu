<?php
// api/get_teacher_data.php
session_start();
header('Content-Type: application/json');

// Proteger el endpoint: solo para profesores logueados
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'profesor') {
    echo json_encode(['success' => false, 'message' => 'Acceso no autorizado.']);
    exit;
}

require_once '../config/db.php';

$teacher_id = $_SESSION['user_id'];
$response = ['success' => false, 'data' => []];

try {
    // 1. Obtener las materias asignadas al profesor
    $stmt_subjects = $pdo->prepare("
        SELECT s.id, s.name 
        FROM subjects s
        JOIN teacher_subjects ts ON s.id = ts.subject_id
        WHERE ts.teacher_user_id = ?
        ORDER BY s.name
    ");
    $stmt_subjects->execute([$teacher_id]);
    $subjects = $stmt_subjects->fetchAll();

    $teacher_data = [];

    // 2. Para cada materia, obtener los estudiantes inscritos
    foreach ($subjects as $subject) {
        $stmt_students = $pdo->prepare("
            SELECT u.full_name, u.email
            FROM users u
            JOIN student_subjects ss ON u.id = ss.student_user_id
            WHERE ss.subject_id = ? AND u.role = 'estudiante'
            ORDER BY u.full_name
        ");
        $stmt_students->execute([$subject['id']]);
        $students = $stmt_students->fetchAll();

        $teacher_data[] = [
            'subject_id' => $subject['id'],
            'subject_name' => $subject['name'],
            'students' => $students
        ];
    }
    
    $response['success'] = true;
    $response['data'] = $teacher_data;

} catch (PDOException $e) {
    $response['message'] = 'Error al consultar la base de datos.';
    // En producción, loguear el error: error_log($e->getMessage());
}

echo json_encode($response);
?>
