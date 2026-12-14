<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
admin_requerido();
$mensaje = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'guardar') {
        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $categoria = trim($_POST['categoria'] ?? 'General');
        $precio = filter_var($_POST['precio'] ?? null, FILTER_VALIDATE_FLOAT);
        $activo = isset($_POST['activo']) ? 1 : 0;
        if ($nombre === '' || $precio === false || $precio < 0) {
            $error = 'Escribe un nombre y un precio válido.';
        } else {
            $imagen = null;
            if (!empty($_FILES['imagen']['name'])) {
                $permitidos = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
                $tipo = mime_content_type($_FILES['imagen']['tmp_name']);
                if (!isset($permitidos[$tipo]) || $_FILES['imagen']['size'] > 3*1024*1024) {
                    $error = 'La imagen debe ser JPG, PNG o WEBP y pesar máximo 3 MB.';
                } else {
                    $imagen = bin2hex(random_bytes(12)).'.'.$permitidos[$tipo];
                    if (!move_uploaded_file($_FILES['imagen']['tmp_name'], __DIR__.'/../uploads/'.$imagen)) {
                        $error = 'No se pudo guardar la imagen. Revisa los permisos de uploads.';
                    }
                }
            }
            if (!$error) {
                if ($id > 0) {
                    if ($imagen) {
                        $stmt = $pdo->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, categoria=?, activo=?, imagen=? WHERE id=?");
                        $stmt->execute([$nombre,$descripcion,$precio,$categoria,$activo,$imagen,$id]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, categoria=?, activo=? WHERE id=?");
                        $stmt->execute([$nombre,$descripcion,$precio,$categoria,$activo,$id]);
                    }
                } else {
                    $stmt = $pdo->prepare("INSERT INTO productos (nombre,descripcion,precio,categoria,activo,imagen) VALUES (?,?,?,?,?,?)");
                    $stmt->execute([$nombre,$descripcion,$precio,$categoria,$activo,$imagen]);
                }
                $mensaje = 'Producto guardado correctamente.';
            }
        }
    } elseif ($accion === 'eliminar') {
        $stmt = $pdo->prepare("DELETE FROM productos WHERE id=?");
        $stmt->execute([(int)($_POST['id'] ?? 0)]);
        $mensaje = 'Producto eliminado.';
    }
}
$editar = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id=?");
    $stmt->execute([(int)$_GET['editar']]);
    $editar = $stmt->fetch() ?: null;
}
$productos = $pdo->query("SELECT * FROM productos ORDER BY creado_en DESC")->fetchAll();
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Productos | Administración</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="admin-panel"><header class="admin-top"><a class="brand" href="../index.php"><span class="brand-mark">✿</span><span>Productos<span class="brand-green">Naturales</span><small>Administración</small></span></a><div><a href="dashboard.php">Panel</a> · <a href="logout.php">Cerrar sesión</a></div></header><main class="admin-content"><a class="back-link" href="dashboard.php">← Panel principal</a><h1>Productos</h1><p>Administra el catálogo que aparece en la tienda.</p><?php if($mensaje): ?><div class="admin-success"><?= h($mensaje) ?></div><?php endif; ?><?php if($error): ?><div class="admin-alert"><?= h($error) ?></div><?php endif; ?><section class="admin-form-card"><h2><?= $editar ? 'Editar producto' : 'Agregar producto' ?></h2><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="accion" value="guardar"><input type="hidden" name="id" value="<?= h($editar['id'] ?? 0) ?>"><div class="form-grid"><div><label>Nombre</label><input name="nombre" required maxlength="150" value="<?= h($editar['nombre'] ?? '') ?>"></div><div><label>Precio (COP)</label><input type="number" name="precio" min="0" step="100" required value="<?= h($editar['precio'] ?? '') ?>"></div><div><label>Categoría</label><input name="categoria" maxlength="100" value="<?= h($editar['categoria'] ?? 'General') ?>"></div><div><label>Fotografía (JPG, PNG o WEBP; máximo 3 MB)</label><input type="file" name="imagen" accept="image/jpeg,image/png,image/webp"></div><div class="form-wide"><label>Descripción</label><textarea name="descripcion" rows="3"><?= h($editar['descripcion'] ?? '') ?></textarea></div></div><label class="check-label"><input type="checkbox" name="activo" value="1" <?= !isset($editar['activo']) || $editar['activo'] ? 'checked' : '' ?>> Mostrar en la tienda</label><button class="btn-primary" type="submit">Guardar producto →</button><?php if($editar): ?> <a class="back-link" href="productos.php">Cancelar edición</a><?php endif; ?></form></section><section class="admin-list"><h2>Catálogo actual (<?= count($productos) ?>)</h2><?php if(!$productos): ?><p>Aún no hay productos registrados.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Producto</th><th>Precio</th><th>Categoría</th><th>Estado</th><th>Acciones</th></tr></thead><tbody><?php foreach($productos as $p): ?><tr><td><?= h($p['nombre']) ?></td><td>$<?= number_format((float)$p['precio'],0,',','.') ?></td><td><?= h($p['categoria']) ?></td><td><?= $p['activo']?'Visible':'Oculto' ?></td><td><a href="?editar=<?= $p['id'] ?>">Editar</a><form class="inline-form" method="post" onsubmit="return confirm('¿Eliminar este producto?')"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="accion" value="eliminar"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button type="submit">Eliminar</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section></main></body></html>