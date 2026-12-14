<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
$existen = (int)$pdo->query("SELECT COUNT(*) FROM administradores")->fetchColumn();
$error = '';
if ($existen > 0) {
    exit('La configuración inicial ya se realizó. Por seguridad, elimina admin/setup.php del servidor.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $nombre = trim($_POST['nombre'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($nombre === '' || $usuario === '' || strlen($password) < 10) {
        $error = 'Completa todos los campos. La contraseña debe tener al menos 10 caracteres.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO administradores (nombre, usuario, password_hash) VALUES (?, ?, ?)");
        try {
            $stmt->execute([$nombre, $usuario, password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: index.php?creado=1');
            exit;
        } catch (PDOException $e) {
            $error = 'No se pudo crear el administrador. Verifica que el usuario no esté repetido.';
        }
    }
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Configurar administración</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="admin-body"><main class="admin-login"><a class="brand" href="../index.php"><span class="brand-mark">✿</span><span>Productos<span class="brand-green">Naturales</span><small>Configuración inicial</small></span></a><h1>Crear administrador</h1><p>Configura el acceso privado a tu tienda.</p><?php if($error): ?><div class="admin-alert"><?= htmlspecialchars($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>"><label>Nombre completo</label><input name="nombre" required maxlength="100"><label>Usuario</label><input name="usuario" required maxlength="60" autocomplete="username"><label>Contraseña (mínimo 10 caracteres)</label><input type="password" name="password" required minlength="10" autocomplete="new-password"><button class="btn-primary" type="submit">Crear administrador →</button></form><small class="setup-warning">Después de crear el administrador, elimina este archivo del hosting: admin/setup.php</small></main></body></html>