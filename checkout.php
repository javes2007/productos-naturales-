<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
if(!isset($_SESSION['carrito'])||!$_SESSION['carrito']){header('Location: carrito.php');exit;}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
$items=[];$total=0;$ids=array_map('intval',array_keys($_SESSION['carrito']));$marks=implode(',',array_fill(0,count($ids),'?'));
$q=$pdo->prepare("SELECT id,nombre,precio FROM productos WHERE activo=1 AND id IN ($marks)");$q->execute($ids);
foreach($q->fetchAll() as $p){$p['cantidad']=(int)$_SESSION['carrito'][$p['id']];$total+=(float)$p['precio']*$p['cantidad'];$items[]=$p;}
if(!$items){$_SESSION['carrito']=[];header('Location: carrito.php');exit;}
$nombre=$_SESSION['usuario_nombre']??'';$direccion='';$telefono='';$error='';
if(($_SESSION['rol']??'')==='cliente'){ $s=$pdo->prepare("SELECT nombre,direccion FROM usuarios WHERE id=?");$s->execute([$_SESSION['usuario_id']]);$u=$s->fetch();if($u){$nombre=$u['nombre'];$direccion=$u['direccion']??'';} }
if($_SERVER['REQUEST_METHOD']==='POST'){
 validar_csrf();$nombre=trim($_POST['nombre']??'');$telefono=trim($_POST['telefono']??'');$direccion=trim($_POST['direccion']??'');$notas=trim($_POST['notas']??'');
 if($nombre===''||$telefono===''||$direccion==='')$error='Completa nombre, teléfono y dirección.';
 elseif(count($items)===0)$error='Tu carrito está vacío.';
 else{
  try{$pdo->beginTransaction();
   $uid=(($_SESSION['rol']??'')==='cliente')?(int)$_SESSION['usuario_id']:null;
   $s=$pdo->prepare("INSERT INTO pedidos (usuario_id,cliente,telefono,direccion,notas,total,estado,metodo_pago) VALUES (?,?,?,?,?,?, 'pendiente','contra_entrega')");
   $s->execute([$uid,$nombre,$telefono,$direccion,$notas,$total]);$pedidoId=(int)$pdo->lastInsertId();
   $d=$pdo->prepare("INSERT INTO pedido_detalles (pedido_id,producto_id,nombre_producto,cantidad,precio_unitario) VALUES (?,?,?,?,?)");
   foreach($items as $p)$d->execute([$pedidoId,$p['id'],$p['nombre'],$p['cantidad'],$p['precio']]);
   $pdo->commit();$_SESSION['carrito']=[];$_SESSION['ultimo_pedido']=$pedidoId;header('Location: pedido-confirmado.php?id='.$pedidoId);exit;
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$error='No fue posible registrar el pedido. Intenta nuevamente.';}
 }
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Finalizar pedido | Productos Naturales</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="admin-panel"><header class="admin-top"><a class="brand" href="index.php">✿ Productos Naturales</a><a href="carrito.php">Volver al carrito</a></header><main class="admin-content"><span class="eyebrow">ÚLTIMO PASO</span><h1>Datos de entrega</h1><p>El pago se realiza contra entrega. No necesitas ingresar datos bancarios.</p><?php if($error):?><div class="admin-alert"><?=h($error)?></div><?php endif;?><section class="admin-form-card"><h2>Resumen: $<?=number_format($total,0,',','.')?> COP</h2><?php foreach($items as $p):?><p><?=h($p['nombre'])?> × <?=$p['cantidad']?></p><?php endforeach;?><form method="post"><input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>"><label>Nombre completo</label><input name="nombre" required maxlength="150" value="<?=h($nombre)?>"><label>Teléfono de contacto</label><input name="telefono" required maxlength="30" value="<?=h($telefono)?>" autocomplete="tel"><label>Dirección de entrega</label><input name="direccion" required maxlength="255" value="<?=h($direccion)?>" autocomplete="street-address"><label>Indicaciones adicionales (opcional)</label><textarea name="notas" rows="3" maxlength="2000"></textarea><p><strong>Método de pago: Contra entrega</strong></p><button class="btn-primary" type="submit">Confirmar pedido →</button></form></section></main></body></html>