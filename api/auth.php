<?php
// api/auth.php
session_start();
header('Content-Type: application/json');

require_once '../config/db.php';

$response = ['success' => false, 'message' => 'Credenciales incorrectas.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    // La contraseña se recibe pero no se usará para la validación principal
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    // --- MODIFICACIÓN IMPORTANTE ---
    // La validación ahora solo comprueba si el campo de email no está vacío.
    if (!empty($email)) {
        try {
            $stmt = $pdo->prepare("SELECT id, full_name, role FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            // Se comprueba únicamente si el usuario existe, ignorando la contraseña.
            if ($user) {
                // Credenciales correctas. Iniciar sesión.
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];
                
                $response['success'] = true;
                unset($response['message']);
            } else {
                // Usuario no encontrado
                $response['message'] = 'El correo electrónico no se encuentra registrado.';
            }
        } catch (PDOException $e) {
            // Error de base de datos
            $response['message'] = 'Error en el servidor. Por favor, intente más tarde.';
        }
    } else {
        // Este mensaje se mostrará si el campo de email está vacío.
        $response['message'] = 'Por favor, ingrese un correo electrónico.';
    }
} else {
    $response['message'] = 'Método no permitido.';
}

echo json_encode($response);
?>

