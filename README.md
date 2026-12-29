# Productos Naturales

Tienda web en PHP + MySQL preparada para hosting compartido como InfinityFree.

## Requisitos
- PHP 8.1 o superior.
- MySQL/MariaDB.
- Extensiones PDO, pdo_mysql y Fileinfo.
- HTTPS habilitado desde el panel del hosting.

## Instalación limpia en InfinityFree
1. Crea tu sitio y una base de datos MySQL desde el panel de InfinityFree.
2. Abre phpMyAdmin, selecciona la base de datos nueva e importa `database.sql`.
3. Sube TODO el contenido del repositorio directamente a la carpeta `htdocs`.
4. Edita `config/database.php` con el host, nombre de base de datos, usuario y contraseña exactos que entrega InfinityFree.
5. Abre `https://TU-DOMINIO/admin/setup.php` y crea el administrador inicial.
6. Elimina `admin/setup.php` del servidor después de crear el administrador.
7. Entra por `/acceso.php` y registra tus productos desde el panel.

## Actualizar una instalación anterior
1. Haz una copia de seguridad de la base de datos desde phpMyAdmin.
2. Importa `database_actualizacion.sql` en la base de datos existente.
3. No importes de nuevo `database.sql` sobre una base de datos que ya contiene información.

## Funciones
- Catálogo responsive con filtros por categoría.
- Registro e inicio de sesión unificado.
- Perfil, dirección y preferencias del cliente.
- Carrito con cantidades y eliminación de productos.
- Checkout con datos de entrega y pago contra entrega.
- Registro del pedido y sus productos en MySQL.
- Historial de pedidos asociado a la cuenta del cliente.
- Panel administrativo para productos y gestión de pedidos/estados.
- Imágenes JPG, PNG y WEBP de máximo 3 MB.

## Archivos principales
- `index.php`: catálogo público.
- `carrito.php`, `checkout.php`, `pedido-confirmado.php`: compra.
- `acceso.php`, `mi-cuenta.php`, `salir.php`: cuentas.
- `admin/`: administración.
- `config/`: conexión y seguridad.
- `database.sql`: instalación nueva.
- `database_actualizacion.sql`: actualización de una base anterior.

## Seguridad
- Contraseñas con hash seguro.
- Consultas preparadas PDO y tokens CSRF.
- Validación de productos y cantidades en servidor.
- No publiques credenciales de base de datos.
- Elimina `admin/setup.php` después de crear el administrador.
- Mantén copias de seguridad de la base de datos.

## Pendiente para publicar
El archivo `config/database.php` conserva credenciales de ejemplo. Debes sustituirlas por las credenciales reales de InfinityFree después de crear la base de datos. La tienda utiliza pago contra entrega; no incluye pasarela de pago en línea.
