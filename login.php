<?php
// login.php - receptor Ajax para validación de credenciales
header('Content-Type: application/json');

// Inicializar respuesta
$response = ['status' => 'error', 'message' => 'Solicitud inválida.'];

// Verificar si $_SERVER['REQUEST_METHOD'] existe
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Obtener datos POST con validación
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $remember = isset($_POST['remember']) ? (int)$_POST['remember'] : 0;
    
    // Validar que los campos no estén vacíos
    if (empty($username) || empty($password)) {
        $response['message'] = 'Usuario y contraseña son obligatorios.';
    } else {
        // Validación simple (usuario predefinido: admin / 12345)
        if ($username === 'admin' && $password === '12345') {
            $response['status'] = 'success';
            $response['message'] = '¡Bienvenido, ' . htmlspecialchars($username) . '! Redirigiendo...';
            
            // Opcional: iniciar sesión
            session_start();
            $_SESSION['username'] = $username;
            $_SESSION['logged_in'] = true;
            
            // Opcional: cookie de "recordarme"
            if ($remember) {
                setcookie('remember_user', $username, time() + (86400 * 30), "/"); // 30 días
            }
            
        } elseif ($username === 'admin' && $password !== '12345') {
            $response['message'] = 'Contraseña incorrecta para el usuario admin.';
        } elseif ($username !== 'admin' && $password === '12345') {
            $response['message'] = 'El usuario no existe. Usuario válido: admin';
        } else {
            $response['message'] = 'Usuario o contraseña incorrectos.';
        }
    }
    
} else {
    // Si no es POST o no existe REQUEST_METHOD, mostrar instrucciones
    if (!isset($_SERVER['REQUEST_METHOD'])) {
        $response['message'] = 'Este archivo debe ser ejecutado a través de un servidor web. Estás ejecutando desde línea de comandos.';
    } else {
        $response['message'] = 'Método no permitido. Usa POST.';
    }
}

// Agregar información de depuración (opcional, solo para desarrollo)
if (isset($_GET['debug']) && $_GET['debug'] === '1') {
    $response['debug'] = [
        'request_method' => $_SERVER['REQUEST_METHOD'] ?? 'NO DEFINIDO',
        'post_data' => $_POST,
        'server_info' => $_SERVER['SERVER_SOFTWARE'] ?? 'No disponible'
    ];
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
