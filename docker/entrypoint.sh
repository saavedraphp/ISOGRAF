#!/bin/bash

# Iniciar SQL Server en segundo plano
/opt/mssql/bin/sqlservr &

# Esperar a que SQL Server esté listo
echo "Esperando a que SQL Server inicie..."
sleep 30s

# Ejecutar el script de inicialización
echo "Ejecutando script de inicialización de base de datos..."
/opt/mssql-tools18/bin/sqlcmd -S localhost -U sa -P $SA_PASSWORD -d master -C -i /docker-entrypoint-initdb.d/schema.sql

if [ $? -eq 0 ]; then
    echo "✓ Base de datos inicializada correctamente"
else
    echo "✗ Error al inicializar la base de datos"
fi

# Mantener el contenedor corriendo
wait
