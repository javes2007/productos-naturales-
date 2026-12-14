<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
function admin_requerido(): void {
    if (($_SESSION['rol'] ?? '') !== 'admin' || empty($_SESSION['admin_id'])) {
        header('Location: ../acceso.php');
        exit;
    }
}
function cliente_requerido(): void {
    if (($_SESSION['rol'] ?? '') !== 'cliente' || empty($_SESSION['usuario_id'])) {
        header('Location: acceso.php');
        exit;
    }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function validar_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            exit('Solicitud no válida. Recarga la página e inténtalo de nuevo.');
        }
    }
}
