# Productos Naturales

Tienda web en PHP + MySQL, preparada para hosting compartido como InfinityFree.

## Requisitos
- PHP 8.1 o superior (con PDO MySQL).
- MySQL/MariaDB.
- Extensiones PDO y pdo_mysql.

## Instalación en InfinityFree
1. Crea una cuenta y un sitio web en InfinityFree.
2. En el panel, crea una base de datos MySQL.
3. Abre phpMyAdmin y selecciona la base de datos creada.
4. Importa el archivo `database.sql`.
5. Sube todos los archivos del proyecto a `htdocs`.
6. Edita `config/database.php` y coloca el host, nombre de base de datos, usuario y contraseña que muestra InfinityFree.
7. Abre tu dominio para comprobar la tienda.

## Estructura
- `index.php`: catálogo público.
- `config/database.php`: conexión PDO a MySQL.
- `database.sql`: tablas de administración, productos y pedidos.
- `assets/`: estilos y JavaScript.

## Importante
- No publiques ni compartas las credenciales reales de MySQL.
- La conexión está preparada para PDO y consultas parametrizadas.
- El panel administrativo y el flujo de pedidos se implementarán en la siguiente etapa.
