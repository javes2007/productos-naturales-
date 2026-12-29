<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
$id=(int)($_GET['id']??0);$s=$pdo->prepare("SELECT id,cliente,total,estado,creado_en FROM pedidos WHERE id=?");$s->execute([$id]);$pedido=$s->fetch();
if(!$pedido){http_response_code(404);exit('Pedido no encontrado.');}
$v=$pdo->prepare("SELECT usuario_id FROM pedidos WHERE id=?");$v->execute([$id]);$owner=$v->fetchColumn();
$esPropietario=(($_SESSION['rol']??'')==='cliente' && (int)$owner===(int)$_SESSION['usuario_id']);
$esUltimoPedido=(int)($_SESSION['ultimo_pedido']??0)===$id;
if(!$esPropietario&&!$esUltimoPedido){http_response_code(403);exit('No tienes permiso para ver este pedido.');}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pedido recibido</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="admin-body"><main class="admin-login"><div class="profile-avatar">✓</div><span class="eyebrow">PEDIDO RECIBIDO</span><h1>¡Gracias por tu compra!</h1><p>Tu pedido <strong>#<?=h($pedido['id'])?></strong> quedó registrado con estado <strong><?=h($pedido['estado'])?></strong>.</p><p>Total: <strong>$<?=number_format((float)$pedido['total'],0,',','.')?> COP</strong></p><p>El pago se realizará contra entrega. El equipo de la tienda podrá contactarte para confirmar los detalles.</p><a class="btn-primary" href="index.php">Volver a la tienda →</a></main></body></html>