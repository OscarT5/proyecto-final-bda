# Proyecto final

## Ejecutar con Docker

En Windows, crea la configuración local y levanta PHP y MySQL:

```powershell
Copy-Item .env.example .env
docker compose up --build -d
```

Abre <http://localhost:8080>. Para detener los servicios sin borrar la base de datos:

```powershell
docker compose down
```

La base se inicializa desde `proyecto_final.sql` la primera vez. El usuario y contraseña de ejemplo son solo para desarrollo local; cambia los valores antes de exponer el servicio.

La contraseña del empleado de ejemplo está desactivada en el volcado. Configura una contraseña válida para ese empleado antes de iniciar sesión.
