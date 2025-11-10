# Sistema de Gestión de Clientes

Demo básico de una aplicación PHP pura conectada a SQL Server para gestionar clientes.

## 🚀 Características

- ✅ Conexión con SQL Server usando PDO
- ✅ PHP puro (sin frameworks)
- ✅ Lista de clientes con todos sus datos
- ✅ Generación de clientes con datos aleatorios
- ✅ Interfaz responsive y moderna
- ✅ Manejo de errores

## 📋 Requisitos

- **Laragon Full 6.0**
- **Nginx 1.22**
- **PHP 8.2.29**
- **SQL Server** (Express, Developer o Standard)
- **Extensión PHP para SQL Server** (php_pdo_sqlsrv)

## 🔧 Configuración del Entorno

### 1. Verificar Extensiones de PHP

Asegúrate de que las siguientes extensiones estén habilitadas en tu `php.ini`:

```ini
extension=pdo_sqlsrv
extension=sqlsrv
```

Para verificar si están instaladas:
```bash
php -m | findstr sqlsrv
```

Si no están instaladas, descárgalas desde:
- [Microsoft Drivers for PHP for SQL Server](https://docs.microsoft.com/en-us/sql/connect/php/download-drivers-php-sql-server)

### 2. Instalar SQL Server

Si no tienes SQL Server instalado:

1. Descarga [SQL Server Express](https://www.microsoft.com/es-es/sql-server/sql-server-downloads)
2. Durante la instalación, configura:
   - Modo de autenticación: **Mixto** (Windows + SQL Server)
   - Usuario: `sa`
   - Contraseña: (establece una segura)

### 3. Configurar la Base de Datos

1. Abre **SQL Server Management Studio (SSMS)** o usa `sqlcmd`
2. Ejecuta el script de la base de datos:

```bash
sqlcmd -S localhost -U sa -P TuContraseña -i database/schema.sql
```

O manualmente, ejecuta el contenido de `database/schema.sql` en SSMS.

### 4. Configurar la Aplicación

Edita el archivo `config/config.php` y ajusta los parámetros de conexión:

```php
define('DB_SERVER', 'localhost');
define('DB_NAME', 'demo_clientes');
define('DB_USERNAME', 'sa');
define('DB_PASSWORD', 'TuContraseña'); // Cambia esto
```

## 🎯 Uso

### Acceder a la Aplicación

1. Inicia Laragon
2. Abre tu navegador y ve a:
```
http://localhost/php_sql_server
```

### Funcionalidades

- **Ver clientes**: La página principal muestra todos los clientes registrados
- **Generar cliente**: Haz clic en "Generar Cliente Aleatorio" para crear un nuevo cliente con datos ficticios
- **Recargar**: Actualiza la lista de clientes

## 📁 Estructura del Proyecto

```
php_sql_server/
├── api/
│   └── generate_client.php    # API para generar clientes aleatorios
├── assets/
│   └── css/
│       └── styles.css          # Estilos de la aplicación
├── config/
│   └── config.php              # Configuración de la base de datos
├── database/
│   └── schema.sql              # Script de creación de la base de datos
├── src/
│   └── Database.php            # Clase de conexión a la base de datos
├── index.php                   # Página principal
└── README.md                   # Este archivo
```

## 🗄️ Estructura de la Tabla

```sql
CREATE TABLE clientes (
    id INT IDENTITY(1,1) PRIMARY KEY,
    nombre NVARCHAR(100) NOT NULL,
    apellido NVARCHAR(100) NOT NULL,
    dni NVARCHAR(20) NOT NULL UNIQUE,
    telefono NVARCHAR(20),
    estado BIT NOT NULL DEFAULT 1,
    fecha_creacion DATETIME2 NOT NULL DEFAULT GETDATE(),
    fecha_edicion DATETIME2 NOT NULL DEFAULT GETDATE()
);
```

### Campos:

- **id**: Identificador único (auto-incremental)
- **nombre**: Nombre del cliente
- **apellido**: Apellido del cliente
- **dni**: DNI único del cliente
- **telefono**: Número de teléfono
- **estado**: Estado activo (1) o inactivo (0)
- **fecha_creacion**: Fecha y hora de creación del registro
- **fecha_edicion**: Fecha y hora de última edición

## 🔍 Solución de Problemas

### Error de conexión a SQL Server

**Error**: `could not find driver`
- **Solución**: Instala las extensiones `php_pdo_sqlsrv` y `php_sqlsrv`

**Error**: `Login failed for user 'sa'`
- **Solución**: Verifica que el usuario y contraseña en `config.php` sean correctos

**Error**: `TCP Provider: No connection could be made`
- **Solución**: 
  1. Verifica que SQL Server esté ejecutándose
  2. Habilita TCP/IP en SQL Server Configuration Manager
  3. Reinicia el servicio de SQL Server

### Extensión no encontrada

Si las extensiones de SQL Server no están disponibles:

1. Descarga los drivers desde [Microsoft](https://docs.microsoft.com/en-us/sql/connect/php/download-drivers-php-sql-server)
2. Copia los archivos `.dll` a la carpeta `ext` de PHP
3. Edita `php.ini` y añade:
   ```ini
   extension=php_pdo_sqlsrv_82_ts_x64.dll
   extension=php_sqlsrv_82_ts_x64.dll
   ```
4. Reinicia Laragon

### Verificar configuración de PHP

```bash
php -i | findstr "sqlsrv"
```

## 📝 Notas Adicionales

- Este proyecto usa **PHP puro** sin frameworks para fines educativos
- La generación de clientes aleatorios incluye validación de DNI único
- El estado activo/inactivo se representa con un campo BIT (1/0)
- Las fechas se formatean automáticamente en el servidor SQL

## 🛡️ Seguridad

Para producción, considera:

- [ ] Cambiar `DEBUG_MODE` a `false` en `config.php`
- [ ] Usar variables de entorno para credenciales
- [ ] Implementar validación y sanitización de datos
- [ ] Añadir protección CSRF
- [ ] Implementar rate limiting
- [ ] Usar HTTPS

## 📄 Licencia

Este proyecto es un demo educativo de código abierto.

## 👤 Autor

Creado para demostración de PHP + SQL Server en Laragon

---

**¿Necesitas ayuda?** Revisa la sección de solución de problemas o verifica los logs de PHP y SQL Server.

instalar extenciones sqlsrv en laragon
instalar el controlador ODBC que esas extensiones necesitan para comunicarse con SQL Server. 