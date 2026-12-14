<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
if (!empty($_SESSION['rol'])) {
    header('Location: ' . ($_SESSION['rol'] === 'admin' ? 'admin/dashboard.php' : 'mi-cuenta.php'));
    exit;
}
$error = '';
$modo = ($_GET['registro'] ?? '') === '1' ? 'registro' : 'login';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $accion = $_POST['accion'] ?? 'login';
    if ($accion === 'registro') {
        $nombre=trim($_POST['nombre']??'');$usuario=trim($_POST['usuario']??'');$email=strtolower(trim($_POST['email']??''));$password=$_POST['password']??'';
        if($nombre===''||$usuario===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<10){$error='Completa los datos correctamente. La contraseña debe tener mínimo 10 caracteres.';$modo='registro';}
        else{
            $stmt=$pdo->prepare("SELECT id FROM usuarios WHERE email=? OR usuario=? LIMIT 1");$stmt->execute([$email,$usuario]);
            if($stmt->fetch()){$error='Ese correo o nombre de usuario ya está registrado.';$modo='registro';}
            else{$stmt=$pdo->prepare("INSERT INTO usuarios (nombre,usuario,email,password_hash) VALUES (?,?,?,?)");$stmt->execute([$nombre,$usuario,$email,password_hash($password,PASSWORD_DEFAULT)]);session_regenerate_id(true);$_SESSION['rol']='cliente';$_SESSION['usuario_id']=(int)$pdo->lastInsertId();$_SESSION['usuario_nombre']=$nombre;header('Location: mi-cuenta.php?bienvenida=1');exit;}
        }
    } else {
        $identificador=trim($_POST['identificador']??'');$password=$_POST['password']??'';
        $stmt=$pdo->prepare("SELECT id,nombre,usuario,password_hash FROM administradores WHERE usuario=? LIMIT 1");$stmt->execute([$identificador]);$admin=$stmt->fetch();
        if($admin&&password_verify($password,$admin['password_hash'])){session_regenerate_id(true);$_SESSION['rol']='admin';$_SESSION['admin_id']=$admin['id'];$_SESSION['admin_nombre']=$admin['nombre'];header('Location: admin/dashboard.php');exit;}
        $stmt=$pdo->prepare("SELECT id,nombre,usuario,email,password_hash FROM usuarios WHERE email=? OR usuario=? LIMIT 1");$stmt->execute([strtolower($identificador),$identificador]);$cliente=$stmt->fetch();
        if($cliente&&password_verify($password,$cliente['password_hash'])){session_regenerate_id(true);$_SESSION['rol']='cliente';$_SESSION['usuario_id']=$cliente['id'];$_SESSION['usuario_nombre']=$cliente['nombre'];header('Location: mi-cuenta.php');exit;}
        $error='No encontramos una cuenta con esos datos. Verifica tu usuario/correo y contraseña.';
    }
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Acceso | Productos Naturales</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="admin-body"><main class="admin-login"><a class="brand" href="index.php"><span class="brand-mark">✿</span><span>Productos<span class="brand-green">Naturales</span><small>Tu espacio de bienestar</small></span></a><h1><?= $modo==='registro'?'Crea tu cuenta':'Qué gusto verte' ?></h1><p><?= $modo==='registro'?'Regístrate para guardar tus datos y gestionar tus compras.':'Inicia sesión para continuar con tu experiencia.' ?></p><?php if($error): ?><div class="admin-alert"><?= htmlspecialchars($error) ?></div><?php endif; ?><div class="access-tabs"><a class="<?= $modo==='login'?'selected':'' ?>" href="acceso.php">Iniciar sesión</a><a class="<?= $modo==='registro'?'selected':'' ?>" href="acceso.php?registro=1">Crear cuenta</a></div><form method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>"><input type="hidden" name="accion" value="<?= $modo ?>"><?php if($modo==='registro'): ?><label>Nombre completo</label><input name="nombre" maxlength="100" required autocomplete="name"><label>Nombre de usuario</label><input name="usuario" maxlength="60" required autocomplete="username"><label>Correo electrónico</label><input type="email" name="email" maxlength="150" required autocomplete="email"><?php else: ?><label>Usuario o correo electrónico</label><input name="identificador" required autocomplete="username"><?php endif; ?><label>Contraseña <?= $modo==='registro'?'(mínimo 10 caracteres)':'' ?></label><input type="password" name="password" <?= $modo==='registro'?'minlength="10"':'' ?> required autocomplete="<?= $modo==='registro'?'new-password':'current-password' ?>"><button class="btn-primary" type="submit"><?= $modo==='registro'?'Crear mi cuenta →':'Iniciar sesión →' ?></button></form><a class="back-link" href="index.php">← Volver a la tienda</a><p class="access-note">Administradores y clientes utilizan este mismo acceso.</p></main></body></html>