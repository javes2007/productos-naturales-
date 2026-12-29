<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
$stmt = $pdo->query("SELECT id, nombre, descripcion, precio, imagen, categoria FROM productos WHERE activo = 1 ORDER BY creado_en DESC");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
$categorias = array_values(array_unique(array_filter(array_column($productos, 'categoria'))));
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Productos Naturales | Bienestar para tu vida</title>
<meta name="description" content="Descubre productos naturales seleccionados para cuidar de ti.">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">✿</span><span>Productos<span class="brand-green">Naturales</span><small>Bienestar en cada elección</small></span></a>
  <nav><a href="#inicio">Inicio</a><a href="#catalogo">Productos</a><a href="#nosotros">Nosotros</a><a href="#contacto">Contacto</a></nav>
  <div style="display:flex;gap:12px;align-items:center"><a class="header-cta" href="carrito.php">Carrito (<?= array_sum($_SESSION['carrito'] ?? []) ?>)</a><a class="header-cta" href="acceso.php">Mi cuenta <span>↗</span></a></div>
</header>
<main>
<section class="hero" id="inicio">
 <div class="hero-copy"><span class="eyebrow">NATURALMENTE MEJOR</span><h1>Pequeñas elecciones.<br><em>Gran bienestar.</em></h1>
 <p>Encuentra productos naturales para acompañar tu día a día. Calidad, cuidado y bienestar en un solo lugar.</p>
 <a class="btn-primary" href="#catalogo">Descubrir productos <span>→</span></a>
 <div class="hero-note"><span class="note-icon">✓</span> Una forma más consciente de cuidarte</div></div>
 <div class="hero-art"><div class="art-circle"></div><div class="art-label"><strong>Vive natural</strong><span>Cuida de ti, todos los días</span></div><div class="leaf leaf-one">✿</div><div class="leaf leaf-two">❧</div></div>
</section>
<section class="trust-strip"><div><b>✳</b> Selección natural</div><div><b>♡</b> Bienestar diario</div><div><b>♧</b> Atención cercana</div></section>
<section class="section" id="catalogo">
 <div class="section-heading"><div><span class="eyebrow">NUESTRO CATÁLOGO</span><h2>Encuentra tus favoritos</h2><p>Productos para sumar bienestar a tu rutina.</p></div><span class="product-count"><?= count($productos) ?> productos</span></div>
 <?php if ($categorias): ?><div class="filters"><button class="filter active" data-filter="all">Todos</button><?php foreach ($categorias as $cat): ?><button class="filter" data-filter="<?= e(mb_strtolower($cat)) ?>"><?= e($cat) ?></button><?php endforeach; ?></div><?php endif; ?>
 <div class="product-grid">
 <?php if (!$productos): ?><div class="empty-state"><div>✿</div><h3>Pronto tendremos novedades</h3><p>Estamos preparando nuestro catálogo de productos naturales.</p></div><?php endif; ?>
 <?php foreach ($productos as $p): ?><article class="product-card" data-category="<?= e(mb_strtolower($p['categoria'] ?? '')) ?>">
   <div class="product-photo"><?php if ($p['imagen']): ?><img src="uploads/<?= e($p['imagen']) ?>" alt="<?= e($p['nombre']) ?>"><?php else: ?><span>✿</span><?php endif; ?><span class="natural-tag">Natural</span></div>
   <div class="product-info"><small><?= e($p['categoria'] ?: 'Bienestar') ?></small><h3><?= e($p['nombre']) ?></h3><p><?= e($p['descripcion']) ?></p><div class="product-bottom"><strong>$<?= number_format((float)$p['precio'], 0, ',', '.') ?></strong><form method="post" action="carrito.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="accion" value="agregar"><input type="hidden" name="producto_id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="cantidad" value="1"><button type="submit">Agregar al carrito +</button></form></div></div>
 </article><?php endforeach; ?>
 </div>
</section>
<section class="about" id="nosotros"><div class="about-symbol">✿</div><div><span class="eyebrow">NUESTRA FILOSOFÍA</span><h2>Lo natural también es<br><em>elegir con intención.</em></h2><p>Creemos en el valor de cuidar de ti con productos seleccionados y una atención cercana. Queremos acompañarte en cada paso hacia hábitos más conscientes.</p></div></section>
<section class="contact" id="contacto"><div><span class="eyebrow">¿PODEMOS AYUDARTE?</span><h2>Estamos aquí para ti.</h2><p>Escríbenos para conocer más sobre nuestros productos.</p></div><a class="btn-light" href="https://wa.me/" target="_blank" rel="noopener">Contáctanos por WhatsApp ↗</a></section>
</main>
<footer><a class="brand footer-brand" href="index.php"><span class="brand-mark">✿</span><span>Productos<span class="brand-green">Naturales</span><small>Bienestar en cada elección</small></span></a><p>© <?= date('Y') ?> Productos Naturales. Todos los derechos reservados.</p><a href="acceso.php">Acceso de usuarios</a></footer>
<script src="assets/js/main.js"></script>
</body></html>