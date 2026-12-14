<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
if (!empty($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
$creado = isset($_GET['creado']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id, nombre, usuario, password_hash FROM administradores WHERE usuario = ? LIMIT 1");
    $stmt->execute([$usuario]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nombre'] = $admin['nombre'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Usuario o contraseña incorrectos.';
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administración | Productos Naturales</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="admin-body"><main class="admin-login"><a class="brand" href="../index.php"><span class="brand-mark">✿</span><span>Productos<span class="brand-green">Naturales</span><small>Panel administrativo</small></span></a><h1>Bienvenido</h1><p>Ingresa para administrar tu tienda.</p><?php if($creado): ?><div class="admin-success">Administrador creado. Ya puedes iniciar sesión.</div><?php endif; ?><?php if($error): ?><div class="admin-alert"><?= htmlspecialchars($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>"><label>Usuario</label><input name="usuario" required autocomplete="username"><label>Contraseña</label><input type="password" name="password" required autocomplete="current-password"><button class="btn-primary" type="submit">Iniciar sesión →</button></form><a class="back-link" href="../index.php">← Volver a la tienda</a></main></body></html>