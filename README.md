# Productos Naturales

Tienda web en PHP + MySQL, preparada para hosting compartido como InfinityFree.

## Requisitos
- PHP 8.1 o superior.
- MySQL/MariaDB.
- Extensiones PDO, pdo_mysql y Fileinfo.

## Instalación en InfinityFree
1. Crea tu sitio web y una base de datos MySQL desde el panel de InfinityFree.
2. Abre phpMyAdmin, selecciona la base de datos creada e importa `database.sql`.
3. Sube el contenido del repositorio a la carpeta `htdocs`.
4. Edita `config/database.php` con los datos de conexión entregados por InfinityFree.
5. Abre `tudominio.com/admin/setup.php` y crea el administrador inicial.
6. Elimina `admin/setup.php` del hosting después de crear el administrador.
7. Entra por `/acceso.php`: es el único acceso para clientes y administradores. Los clientes pueden crear cuenta allí.

## Funciones disponibles
- Catálogo público con filtros de productos.
- Diseño responsive blanco y verde.
- Un solo inicio de sesión para administradores y clientes; el rol se detecta automáticamente.
- Registro de clientes con nombre, usuario, correo y contraseña.
- Perfil privado del cliente: cambiar nombre, usuario, correo y dirección de residencia.
- Preferencias personales de apariencia: color y estilo del perfil.
- Cambio de contraseña con verificación de contraseña actual.
- Panel administrativo para crear, editar, ocultar y eliminar productos.
- Carga de imágenes JPG, PNG y WEBP de hasta 3 MB.
- Base de datos con usuarios, administradores, productos y estructura de pedidos.

## Estructura
- `index.php`: tienda pública.
- `acceso.php`: login y registro unificados.
- `mi-cuenta.php`: perfil y configuración del cliente.
- `salir.php`: cierre de sesión.
- `admin/`: panel administrativo.
- `config/`: conexión y seguridad de sesiones.
- `database.sql`: estructura MySQL.

## Seguridad y privacidad
- Las contraseñas se guardan con hash seguro.
- Los formularios privados validan token CSRF.
- Los clientes solo pueden editar su propio perfil.
- La dirección de residencia es un dato privado de la cuenta y no se muestra en el catálogo.
- No publiques credenciales de base de datos.
- Elimina `admin/setup.php` después de crear el primer administrador.

## Pendiente
El historial y el flujo completo de compra/pedidos todavía deben conectarse a la tienda.
