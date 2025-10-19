<?php
// api/get_academic_data.php
session_start();
header('Content-Type: application/json');

// Proteger el endpoint: solo para administradores
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'administrador') {
    echo json_encode(['success' => false, 'message' => 'Acceso no autorizado.']);
    exit;
}

require_once '../config/db.php';

$action = $_GET['action'] ?? '';
$response = ['success' => false, 'message' => 'Acción no válida.'];

try {
    if ($action === 'get_careers') {
        $stmt = $pdo->query("SELECT id, name FROM careers ORDER BY name");
        $careers = $stmt->fetchAll();
        $response = ['success' => true, 'data' => $careers];
    } 
    elseif ($action === 'get_subjects' && isset($_GET['career_id'])) {
        $career_id = filter_var($_GET['career_id'], FILTER_VALIDATE_INT);
        // --- CAMBIO AQUÍ: Se añade 'semester' a la consulta y se ordena por semestre ---
        $stmt = $pdo->prepare("SELECT id, name, semester FROM subjects WHERE career_id = ? ORDER BY semester, name");
        $stmt->execute([$career_id]);
        $subjects = $stmt->fetchAll();
        $response = ['success' => true, 'data' => $subjects];
    } 
    elseif ($action === 'get_subject_details' && isset($_GET['subject_id'])) {
        $subject_id = filter_var($_GET['subject_id'], FILTER_VALIDATE_INT);
        
        // Obtener profesor asignado
        $stmt_teacher = $pdo->prepare("
            SELECT u.full_name 
            FROM users u
            JOIN teacher_subjects ts ON u.id = ts.teacher_user_id
            WHERE ts.subject_id = ?
        ");
        $stmt_teacher->execute([$subject_id]);
        $teacher = $stmt_teacher->fetch();

        // Obtener estudiantes inscritos
        $stmt_students = $pdo->prepare("
            SELECT u.full_name, u.email 
            FROM users u
            JOIN student_subjects ss ON u.id = ss.student_user_id
            WHERE ss.subject_id = ?
            ORDER BY u.full_name
        ");
        $stmt_students->execute([$subject_id]);
        $students = $stmt_students->fetchAll();

        $response = [
            'success' => true, 
            'data' => [
                'teacher' => $teacher ? $teacher['full_name'] : 'No asignado',
                'students' => $students
            ]
        ];
    }
    elseif ($action === 'get_all_teachers') {
        $stmt = $pdo->query("SELECT id, full_name FROM users WHERE role = 'profesor' ORDER BY full_name");
        $teachers = $stmt->fetchAll();
        $response = ['success' => true, 'data' => $teachers];
    }
    elseif ($action === 'get_available_students' && isset($_GET['subject_id'])) {
        $subject_id = filter_var($_GET['subject_id'], FILTER_VALIDATE_INT);
        $stmt = $pdo->prepare("
            SELECT u.id, u.full_name 
            FROM users u 
            WHERE u.role = 'estudiante' AND u.id NOT IN (
                SELECT ss.student_user_id FROM student_subjects ss WHERE ss.subject_id = ?
            )
            ORDER BY u.full_name
        ");
        $stmt->execute([$subject_id]);
        $students = $stmt->fetchAll();
        $response = ['success' => true, 'data' => $students];
    }
    // ===== FIN DE CÓDIGO NUEVO =====
    elseif ($action === 'get_all_teachers_with_subjects') {
        $stmt = $pdo->query("
            SELECT 
                u.id, 
                u.full_name, 
                u.email, 
                GROUP_CONCAT(s.name SEPARATOR ', ') as subjects
            FROM users u
            LEFT JOIN teacher_subjects ts ON u.id = ts.teacher_user_id
            LEFT JOIN subjects s ON ts.subject_id = s.id
            WHERE u.role = 'profesor'
            GROUP BY u.id, u.full_name, u.email
            ORDER BY u.full_name
        ");
        $teachers = $stmt->fetchAll();
        $response = ['success' => true, 'data' => $teachers];
    }
    elseif ($action === 'get_pending_payment_students') {
        $stmt = $pdo->query("
            SELECT u.full_name, u.email, c.name as career_name
            FROM users u
            JOIN students s ON u.id = s.user_id
            LEFT JOIN careers c ON s.career_id = c.id
            WHERE u.role = 'estudiante' AND s.payment_status = 'pendiente'
            ORDER BY u.full_name
        ");
        $students = $stmt->fetchAll();
        $response = ['success' => true, 'data' => $students];
    }
    elseif ($action === 'get_all_subjects_by_career') {
        $stmt = $pdo->query("
            SELECT s.name as subject_name, c.name as career_name, s.semester
            FROM subjects s
            JOIN careers c ON s.career_id = c.id
            ORDER BY c.name, s.semester, s.name
        ");
        $subjects = $stmt->fetchAll();
        $response = ['success' => true, 'data' => $subjects];
    }
    elseif ($action === 'get_student_subjects' && isset($_GET['student_id'])) {
        $student_id = filter_var($_GET['student_id'], FILTER_VALIDATE_INT);
        $stmt = $pdo->prepare("
            SELECT s.name as subject_name, s.semester
            FROM subjects s
            JOIN student_subjects ss ON s.id = ss.subject_id
            WHERE ss.student_user_id = ?
            ORDER BY s.semester, s.name
        ");
        $stmt->execute([$student_id]);
        $subjects = $stmt->fetchAll();
        $response = ['success' => true, 'data' => $subjects];
    }

} catch (PDOException $e) {
    // error_log($e->getMessage());
    $response = ['success' => false, 'message' => 'Error al consultar la base de datos.'];
}

echo json_encode($response);
?>