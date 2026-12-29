<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
if (!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
if ($_SERVER['REQUEST_METHOD']==='POST') {
 validar_csrf();
 $accion=$_POST['accion']??'';
 $id=(int)($_POST['producto_id']??0);
 if($accion==='agregar' && $id>0){
  $q=$pdo->prepare("SELECT id FROM productos WHERE id=? AND activo=1");$q->execute([$id]);
  if($q->fetch()) $_SESSION['carrito'][$id]=min(30,(int)($_SESSION['carrito'][$id]??0)+max(1,(int)($_POST['cantidad']??1)));
 } elseif($accion==='actualizar'){
  foreach(($_POST['cantidades']??[]) as $pid=>$cantidad){$pid=(int)$pid;$cantidad=(int)$cantidad;if($cantidad<=0)unset($_SESSION['carrito'][$pid]);else $_SESSION['carrito'][$pid]=min(30,$cantidad);}
 } elseif($accion==='quitar'){unset($_SESSION['carrito'][$id]);}
 header('Location: carrito.php');exit;
}
$items=[];$total=0;
if($_SESSION['carrito']){
 $ids=array_map('intval',array_keys($_SESSION['carrito']));$marks=implode(',',array_fill(0,count($ids),'?'));
 $q=$pdo->prepare("SELECT id,nombre,precio,imagen,activo FROM productos WHERE id IN ($marks) AND activo=1");$q->execute($ids);
 foreach($q->fetchAll() as $p){$p['cantidad']=(int)$_SESSION['carrito'][$p['id']];$p['subtotal']=$p['cantidad']*(float)$p['precio'];$total+=$p['subtotal'];$items[]=$p;}
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Mi carrito | Productos Naturales</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="admin-panel"><header class="admin-top"><a class="brand" href="index.php">✿ Productos Naturales</a><a href="index.php">Seguir comprando</a></header><main class="admin-content"><span class="eyebrow">TU COMPRA</span><h1>Mi carrito</h1><?php if(!$items): ?><section class="admin-form-card"><p>Tu carrito está vacío.</p><a class="btn-primary" href="index.php">Ver productos →</a></section><?php else: ?><form method="post" class="admin-form-card"><input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>"><input type="hidden" name="accion" value="actualizar"><div class="table-wrap"><table><thead><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr></thead><tbody><?php foreach($items as $p): ?><tr><td><?=h($p['nombre'])?></td><td>$<?=number_format($p['precio'],0,',','.')?></td><td><input style="width:75px" type="number" min="0" max="30" name="cantidades[<?=$p['id']?>]" value="<?=$p['cantidad']?>"></td><td>$<?=number_format($p['subtotal'],0,',','.')?></td><td><button formaction="carrito.php" formmethod="post" name="accion" value="quitar" onclick="this.form.insertAdjacentHTML('beforeend','<input type=hidden name=producto_id value=<?=$p['id']?>>')">Quitar</button></td></tr><?php endforeach; ?></tbody></table></div><p><strong>Total: $<?=number_format($total,0,',','.')?> COP</strong></p><button class="btn-primary" type="submit">Actualizar carrito</button> <a class="btn-primary" href="checkout.php">Continuar al pedido →</a></form><?php endif; ?></main></body></html>