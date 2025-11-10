# Docker SQL Server con Inicialización Automática

Configuración de SQL Server usando Docker Compose con inicialización automática de la base de datos.

## 🐳 Requisitos

- Docker Desktop instalado
- Al menos 2GB de RAM disponible para el contenedor

## 🚀 Uso

### Iniciar el contenedor

```bash
docker-compose up -d
```

La base de datos `demo_clientes` se creará automáticamente al iniciar el contenedor.

### Verificar que está corriendo

```bash
docker-compose ps
```

### Ver logs (para verificar la inicialización)

```bash
docker-compose logs -f sqlserver
```

Deberías ver el mensaje: `✓ Base de datos inicializada correctamente`

### Detener el contenedor

```bash
docker-compose down
```

### Reiniciar desde cero (eliminar datos)

```bash
docker-compose down -v
docker-compose up -d
```

## 🔧 Configuración

### Credenciales por defecto

- **Servidor**: `localhost,1433`
- **Usuario**: `sa`
- **Contraseña**: `YourStrong@Passw0rd`
- **Base de datos**: `demo_clientes`

> ⚠️ **Importante**: Cambia la contraseña en el archivo `docker-compose.yml` antes de usar en producción.

### Conectar desde PHP (Laragon)

Actualiza `config/config.php`:

```php
define('DB_SERVER', 'localhost,1433');
define('DB_NAME', 'demo_clientes');
define('DB_USERNAME', 'sa');
define('DB_PASSWORD', 'YourStrong@Passw0rd');
```

## 📁 Archivos importantes

- `docker-compose.yml` - Configuración de Docker
- `docker/entrypoint.sh` - Script de inicialización automática
- `database/schema.sql` - Script SQL que se ejecuta al iniciar

## 🔍 Comandos útiles

### Conectar con sqlcmd

```bash
docker exec -it php_sqlserver_db /opt/mssql-tools/bin/sqlcmd -S localhost -U sa -P YourStrong@Passw0rd
```

### Ver bases de datos

```bash
docker exec -it php_sqlserver_db /opt/mssql-tools/bin/sqlcmd -S localhost -U sa -P YourStrong@Passw0rd -Q "SELECT name FROM sys.databases"
```

### Ver clientes en la tabla

```bash
docker exec -it php_sqlserver_db /opt/mssql-tools/bin/sqlcmd -S localhost -U sa -P YourStrong@Passw0rd -d demo_clientes -Q "SELECT * FROM clientes"
```

### Ejecutar el script SQL manualmente

```bash
docker exec -it php_sqlserver_db /opt/mssql-tools/bin/sqlcmd -S localhost -U sa -P YourStrong@Passw0rd -i /docker-entrypoint-initdb.d/schema.sql
```

### Entrar al contenedor

```bash
docker exec -it php_sqlserver_db bash
```

## 🔄 Cómo funciona

1. Docker Compose inicia el contenedor SQL Server
2. El script `entrypoint.sh` se ejecuta automáticamente
3. SQL Server se inicia en segundo plano
4. Espera 30 segundos para que SQL Server esté listo
5. Ejecuta el script `schema.sql` que:
   - Crea la base de datos `demo_clientes`
   - Crea la tabla `clientes`
   - Inserta datos de ejemplo

## ⚠️ Solución de problemas

### La base de datos no se crea

- Verifica los logs: `docker-compose logs sqlserver`
- Asegúrate de que el archivo `docker/entrypoint.sh` tenga permisos de ejecución
- Espera un poco más, SQL Server puede tardar en iniciar

### Error de conexión desde PHP

- Verifica que el contenedor esté corriendo: `docker-compose ps`
- Prueba la conexión: `docker exec -it php_sqlserver_db /opt/mssql-tools/bin/sqlcmd -S localhost -U sa -P YourStrong@Passw0rd -Q "SELECT 1"`
- Verifica las credenciales en `config/config.php`

### Recrear la base de datos

```bash
docker-compose down -v
docker-compose up -d
```

## 📝 Notas

- Los datos persisten en el volumen `sqlserver_data`
- El script de inicialización solo se ejecuta la primera vez
- Para reinicializar, elimina el volumen con `-v`
- El puerto `1433` está expuesto en localhost
