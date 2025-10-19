<?php
// api/manage_assignments.php
session_start();
header('Content-Type: application/json');

// 1. VERIFICACIÓN DE SEGURIDAD: Solo los administradores pueden realizar estas acciones.
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'administrador') {
    echo json_encode(['success' => false, 'message' => 'Acceso no autorizado.']);
    exit;
}

require_once '../config/db.php';

// Decodificar el cuerpo de la petición JSON
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$response = ['success' => false, 'message' => 'Acción no válida o datos insuficientes.'];

try {
    // 2. SWITCH PARA MANEJAR LAS DIFERENTES ACCIONES
    switch ($action) {
        // --- GESTIÓN DE PROFESORES ---
        case 'assign_teacher':
            if (isset($input['subject_id'], $input['teacher_id'])) {
                // Eliminar cualquier asignación previa para esa asignatura
                $stmt_delete = $pdo->prepare("DELETE FROM teacher_subjects WHERE subject_id = ?");
                $stmt_delete->execute([$input['subject_id']]);
                
                // Insertar la nueva asignación
                $stmt_insert = $pdo->prepare("INSERT INTO teacher_subjects (subject_id, teacher_user_id) VALUES (?, ?)");
                $stmt_insert->execute([$input['subject_id'], $input['teacher_id']]);
                
                $response = ['success' => true, 'message' => 'Profesor asignado correctamente.'];
            }
            break;

        // --- GESTIÓN DE ESTUDIANTES EN ASIGNATURAS ---
        case 'add_student_to_subject':
            if (isset($input['subject_id'], $input['student_id'])) {
                // Usamos INSERT IGNORE para evitar errores si el estudiante ya está inscrito
                $stmt = $pdo->prepare("INSERT IGNORE INTO student_subjects (subject_id, student_user_id) VALUES (?, ?)");
                $stmt->execute([$input['subject_id'], $input['student_id']]);
                
                if ($stmt->rowCount() > 0) {
                    $response = ['success' => true, 'message' => 'Estudiante añadido correctamente.'];
                } else {
                    $response = ['success' => false, 'message' => 'El estudiante ya estaba inscrito en esta asignatura.'];
                }
            }
            break;
            
        case 'remove_student_from_subject':
            if (isset($input['subject_id'], $input['student_id'])) {
                $stmt = $pdo->prepare("DELETE FROM student_subjects WHERE subject_id = ? AND student_user_id = ?");
                $stmt->execute([$input['subject_id'], $input['student_id']]);
                $response = ['success' => true, 'message' => 'Estudiante eliminado de la asignatura.'];
            }
            break;

        // --- GESTIÓN DE ESTUDIANTES EN CARRERAS ---
        case 'update_student_career':
            if (isset($input['student_id'], $input['career_id'])) {
                $stmt = $pdo->prepare("UPDATE students SET career_id = ? WHERE user_id = ?");
                $stmt->execute([$input['career_id'], $input['student_id']]);
                $response = ['success' => true, 'message' => 'Carrera del estudiante actualizada.'];
            }
            break;
    }
} catch (PDOException $e) {
    // En caso de un error de base de datos, devolver un mensaje genérico.
    $response['message'] = 'Error en la base de datos: ' . $e->getMessage();
}

echo json_encode($response);
?>