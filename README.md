# Proyecto final: base de datos distribuida

## Iniciar

En Windows, copia `.env.example` como `.env` y ejecuta:

```powershell
Copy-Item .env.example .env
docker compose up --build -d
```

La aplicación queda en <http://localhost:8080>. Para detener los contenedores sin borrar los datos:

```powershell
docker compose down
```

## Administración web de las bases de datos

phpMyAdmin está disponible en <http://localhost:8081> y permite elegir entre `Central` y los nodos `F1`–`F4`. Inicia sesión con las credenciales de MySQL definidas por `MYSQL_USER` y `MYSQL_PASSWORD` en `.env`; el panel solo escucha en localhost.

El usuario de la aplicación PHP es distinto: el registro de empleado usa el ID `1`. Su contraseña está almacenada como hash en la base de datos y no se puede leer desde ahí.

## Distribución

- `db` es la central: conserva empleados, categorías y registros.
- `f1`–`f4` guardan los fragmentos horizontales de `producto`; los datos iniciales de cada fragmento están en `nodes/f1/`–`nodes/f4/`.
- Los scripts de la aplicación están en `php/`. Al iniciar, `php/migrate-products.php` mueve los productos existentes de la central al nodo asignado. Los registros de actividad permanecen en la central.
- Las consultas y operaciones de productos usan los cuatro nodos mediante `php/database.php`.

Los umbrales y asignaciones se configuran en `.env`. Los predicados son estrictos (`>`):

| Fragmento | Precio de venta | Disponibilidad |
| --- | --- | --- |
| F1 | `> 50` | `> 20` |
| F2 | `> 50` | `<= 20` |
| F3 | `<= 50` | `> 20` |
| F4 | `<= 50` | `<= 20` |

Los productos iniciales se reparten entre los cuatro fragmentos según estos predicados.

Los servicios usan las mismas credenciales definidas en `.env`. Son valores de desarrollo; cámbialos antes de exponer los contenedores fuera de tu equipo.

## Nodos en equipos separados

Cada carpeta `nodes/f1/`–`nodes/f4/` también incluye un Compose independiente y su `.env.example`. En el equipo que alojará cada nodo, desde la raíz del proyecto:

```powershell
Set-Location .\nodes\f1
Copy-Item .env.example .env
```

Repite el proceso con la carpeta del nodo correspondiente. En cada `.env`, configura `MYSQL_BIND_IP` con la IP de Radmin de ese equipo para permitir conexiones por la VPN; `127.0.0.1` solo permite conexiones locales. Después, inicia ese nodo:

```powershell
docker compose up -d
docker compose ps
```

Permite el puerto TCP configurado en `MYSQL_PORT` únicamente desde la red de Radmin en el firewall; no expongas MySQL a Internet. Cada nodo conserva sus datos en un volumen propio y ejecuta `schema.sql` y `products.sql` solo al inicializar un volumen vacío.

El Compose principal de la raíz sigue ejecutando la aplicación, la central y los cuatro nodos en una sola máquina. Para conectar la aplicación central a estos nodos remotos, también habrá que configurar sus IP de Radmin en el `.env` de la aplicación y ajustar el Compose principal para no iniciar los nodos locales.
