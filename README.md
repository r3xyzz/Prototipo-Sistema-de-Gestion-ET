# Sistema de Gestión de Inventario - Constructora Esquema

Proyecto en PHP puro (vanilla) + MySQL (XAMPP) + CMD para gestionar el inventario de materiales de una empresa constructora.

## Funcionalidades

- **Dashboard**: resumen del inventario, valor total, alertas de stock bajo y últimos movimientos.
- **Materiales**: CRUD completo (crear, listar, editar, eliminar), con categoría, proveedor, unidad de medida, stock actual/mínimo y precio unitario.
- **Movimientos de inventario**: registro de entradas (compras/ingresos) y salidas (uso en obra), que actualizan el stock automáticamente y validan que no se pueda sacar más de lo disponible.
- **Categorías**: gestión simple de categorías de materiales (cemento, fierros, acabados, herramientas, etc.).
- **Proveedores**: gestión simple de proveedores con datos de contacto.

## Requisitos

- PHP 7.4 o superior (con extensión PDO y pdo_mysql habilitadas)
- MySQL o MariaDB
- Un servidor local como **XAMPP**, **WAMP**, **Laragon** o `php -S` con MySQL aparte

## Instalación

1. **Base de datos**: abre phpMyAdmin (o tu cliente MySQL) y ejecuta el script `sql/schema.sql`. Esto crea la base de datos `gestion_inventario_constructora`, sus tablas, y algunos datos de ejemplo.

2. **Configuración de conexión**: abre `config/db.php` y ajusta si es necesario:
   ```php
   $DB_HOST = 'localhost';
   $DB_NAME = 'gestion_inventario_constructora';
   $DB_USER = 'root';
   $DB_PASS = '';
   ```
   (Estos son los valores por defecto de XAMPP/WAMP en local).

3. **Copiar el proyecto**: coloca la carpeta `gestion-inventario` dentro de tu carpeta pública del servidor:
   - XAMPP (Windows/Mac): `htdocs/gestion-inventario`
   - WAMP: `www/gestion-inventario`
   - Laragon: `www/gestion-inventario`

4. **Iniciar Apache y MySQL** desde el panel de control de XAMPP/WAMP.

5. Abre en el navegador: `http://localhost/gestion-inventario/`

### Alternativa rápida sin XAMPP (servidor embebido de PHP)

Si tienes PHP instalado y MySQL corriendo por separado:
```bash
cd gestion-inventario
php -S localhost:8000
```
Y visita `http://localhost:8000/`

## Estructura del proyecto

```
gestion-inventario/
├── config/
│   └── db.php              # Conexión PDO a la base de datos
├── includes/
│   ├── header.php          # Navbar y apertura del HTML
│   ├── footer.php          # Cierre del HTML
│   └── funciones.php       # Funciones auxiliares (formato moneda, mensajes, etc.)
├── materiales/
│   ├── listar.php
│   ├── agregar.php
│   ├── editar.php
│   └── eliminar.php
├── movimientos/
│   ├── listar.php
│   └── registrar.php       # Registra entrada/salida y actualiza el stock
├── categorias/
│   └── listar.php          # Listar + agregar + eliminar en una sola vista
├── proveedores/
│   └── listar.php          # Listar + agregar + eliminar en una sola vista
├── assets/css/style.css
├── sql/schema.sql
└── index.php                # Dashboard
```

## By

- Ethan joshua silvestre badia
