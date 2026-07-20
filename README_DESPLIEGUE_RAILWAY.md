# Electro Frío API V10 en Railway

Esta rama está preparada para desplegar Laravel 10 con Docker y MySQL en Railway.

## Servicios

1. Servicio de aplicación desde este repositorio y la rama `electrofrio-backend-v10`.
2. Servicio MySQL agregado al mismo proyecto.
3. Volumen opcional montado en `/var/www/html/storage/app/public` para conservar fotografías.

## Variables de la aplicación

```dotenv
APP_NAME=Electro Frío
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:REEMPLAZAR_CON_UNA_CLAVE_GENERADA
APP_URL=https://REEMPLAZAR.railway.app
FRONTEND_URL=https://electro-frio-frontend.vercel.app
FRONTEND_URLS=https://electro-frio-frontend.vercel.app
LOG_CHANNEL=stderr
LOG_LEVEL=warning
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
ADMIN_NAME=Administrador Electro Frío
ADMIN_EMAIL=admin@electrofrio.bo
ADMIN_PASSWORD=REEMPLAZAR_CON_UNA_CLAVE_SEGURA
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
FILESYSTEM_DISK=public
```

Genera `APP_KEY` desde Laragon con:

```bash
php artisan key:generate --show
```

Después del primer despliegue, genera el dominio público y actualiza `APP_URL` con ese dominio.

## Verificación

La dirección `https://TU-DOMINIO.railway.app/api/health` debe responder:

```json
{"estado":"ok","servicio":"Electro Frío API"}
```

El contenedor ejecuta automáticamente las migraciones y crea el administrador inicial. Los secretos nunca deben guardarse en GitHub.
