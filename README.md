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
4. Edita `config/database.php` y reemplaza los valores de ejemplo por el host, nombre de base de datos, usuario y contraseña que proporciona InfinityFree.
5. Abre `https://tu-dominio/admin/setup.php` para crear el primer administrador. Usa una contraseña única de al menos 10 caracteres.
6. **Elimina `admin/setup.php` del hosting después de crear el administrador.**
7. Abre tu dominio para ver la tienda y entra a `/admin/` para administrar productos.

## Funciones disponibles
- Catálogo público con filtros por categoría.
- Diseño adaptable a celulares y computadores.
- Administración con inicio y cierre de sesión.
- Alta, edición, ocultación y eliminación de productos.
- Carga de imágenes JPG, PNG y WEBP de hasta 3 MB.
- Esquema MySQL para administradores, productos y pedidos.
- Protección CSRF en formularios administrativos y contraseñas con hash seguro.

## Estructura
- `index.php`: catálogo público.
- `admin/`: inicio de sesión, panel y gestión de productos.
- `config/database.php`: conexión PDO a MySQL.
- `config/auth.php`: sesión y protección CSRF.
- `database.sql`: estructura de la base de datos.
- `assets/`: estilos y JavaScript.
- `uploads/`: imágenes de productos.

## Importante
- No publiques credenciales reales de MySQL.
- No dejes `admin/setup.php` en el hosting después de crear el primer administrador.
- El esquema de pedidos está creado; el proceso de compra y la gestión de pedidos todavía no están conectados a la tienda.
