# CashTackr

[← Volver al README Principal](../README.md)

---

## ⚙️ Variables de Entorno (`.env` Raíz)

### `.env` (en la ruta base)

_Este archivo contiene las variables de entorno principales para la configuración del entorno de desarrollo de Docker._

```.env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:3000
APP_PORT=3000
VITE_PORT=5173
APP_DOMAIN=localhost

# TAGS DE IMÁGENES POR SERVICIO
WEB_IMAGE_TAG=alpha-1
APP_IMAGE_TAG=alpha-1
NODE_IMAGE_TAG=alpha-1
WORKER_IMAGE_TAG=alpha-1
SCHEDULER_IMAGE_TAG=alpha-1
DB_IMAGE_TAG=alpha-1
VITE_IMAGE_TAG=alpha-1

STRIPE_CLI_IMAGE_TAG=v1.55.14
STRIPE_SECRET=sk_test_blahblah
STRIPE_WEBHOOK_URL=http://web:80/stripe/webhook

CONTAINER_PREFIX=app_laravel
CONTAINER_APP_NAME=${CONTAINER_PREFIX}_php
CONTAINER_WEB_NAME=${CONTAINER_PREFIX}_web
CONTAINER_NODE_NAME=${CONTAINER_PREFIX}_node
CONTAINER_DB_NAME=${CONTAINER_PREFIX}_db
CONTAINER_DB_MANAGER_NAME=${CONTAINER_PREFIX}_db_manager
CONTAINER_MAIL_NAME=${CONTAINER_PREFIX}_mail
CONTAINER_QUEUE_NAME=${CONTAINER_PREFIX}_queue

PHP_VERSION=8.5.10-fpm-alpine3.24
NGINX_VERSION=1.31.6-alpine3.24
NODE_VERSION=24-alpine3.23
PGADMIN_VERSION=9.17
MAILPIT_VERSION=v1.31.0
POSTGRES_VERSION=14.24-alpine3.23

MAILPIT_UI_PORT=8025
MAILPIT_SMTP_PORT=1025
DB_MANAGER_PORT=8080

# CONFIGURACIÓN DE BASE DE DATOS (PostgreSQL)
DB_CONNECTION=pgsql
DB_HOST=db_postgres
DB_PORT=5432
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=Secret_Password123!
DB_USER_PASSWORD=admin@db.com
DB_ROOT_PASSWORD=root_password
DB_PORT_FORWARD=5432

# CONFIGURACIÓN DE CACHÉ, SESIÓN Y COLAS
CACHE_STORE=redis
SESSION_DRIVER=database
SESSION_LIFETIME=120
QUEUE_CONNECTION=redis

# CONFIGURACIÓN DE REDIS
REDIS_CLIENT=phpredis
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379

# CONFIGURACIÓN DE MAILPIT / LARAVEL
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="no-reply@localhost"
MAIL_FROM_NAME="${APP_NAME}"

# ALMACENAMIENTO Y VITE
FILESYSTEM_DISK=local
VITE_APP_NAME="${APP_NAME}"
```

| Bloque                       | Variables clave                                                                                                                    | Qué controla                                                                    |
| :--------------------------- | :--------------------------------------------------------------------------------------------------------------------------------- | :------------------------------------------------------------------------------ |
| **App y entorno**            | APP_NAME, APP_ENV, APP_KEY, APP_DEBUG, APP_URL, APP_PORT, APP_DOMAIN                                                               | Identidad de Laravel, modo de depuración, clave de cifrado y URL/puerto local.  |
| **Frontend / Vite**          | VITE_PORT, VITE_APP_NAME                                                                                                           | Puerto del servidor de desarrollo de Vite y nombre expuesto al bundle.          |
| **Tags de imágenes**         | \*\_IMAGE_TAG, STRIPE_CLI_IMAGE_TAG                                                                                                | Versión/etiqueta de cada imagen Docker (en el README, valores de referencia).   |
| **Contenedores y versiones** | CONTAINER*PREFIX, CONTAINER*\*\_NAME, PHP_VERSION, NGINX_VERSION, NODE_VERSION, PGADMIN_VERSION, MAILPIT_VERSION, POSTGRES_VERSION | Nombres de servicios en Compose y versiones base de cada runtime o herramienta. |
| **Base de datos**            | DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, DB_USER_PASSWORD, DB_ROOT_PASSWORD, DB_PORT_FORWARD        | Conexión a PostgreSQL, credenciales de ejemplo y puertos internos/expuestos.    |
| **Caché, sesión y colas**    | CACHE_STORE, SESSION_DRIVER, SESSION_LIFETIME, QUEUE_CONNECTION                                                                    | Dónde se guardan caché, sesiones y trabajos en segundo plano.                   |
| **Redis**                    | REDIS_CLIENT, REDIS_HOST, REDIS_PASSWORD, REDIS_PORT                                                                               | Cliente y acceso a Redis para caché/colas.                                      |
| **Correo (Mailpit)**         | MAIL*MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_ENCRYPTION, MAIL_FROM*\*                                     | Captura local de correos salientes sin enviarlos al exterior.                   |
| **Pagos y archivos**         | STRIPE_SECRET, STRIPE_WEBHOOK_URL, FILESYSTEM_DISK                                                                                 | Pruebas de Stripe (webhook interno en Docker) y disco de almacenamiento local.  |

### 📄 Archivo: Configuración para `src/.env` de Laravel

> Copia el bloque correspondiente al motor de base de datos que vayas a utilizar dentro del archivo c (`archivo .env`) de tu proyecto Laravel (`src/.env`):

```.env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:3000

APP_LOCALE=es
APP_FALLBACK_LOCALE=es
APP_FAKER_LOCALE=es_ES

APP_MAINTENANCE_DRIVER=file
# APP_MAINTENANCE_STORE=database

# PHP_CLI_SERVER_WORKERS=4

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=pgsql
DB_HOST=db_postgres
DB_PORT=5432
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=Secret_Password123!

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local

QUEUE_CONNECTION=redis
CACHE_STORE=file
# CACHE_PREFIX=

STRIPE_CLI_IMAGE_TAG=v1.23.0
STRIPE_SECRET=sk_test_blahblah

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379

# Servicio de correo (Mailpit)
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="no-reply@localhost"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"

OPENROUTER_DEFAULT_MODEL=nvidia/nemotron-3.5-super-vl:free
OPENROUTER_DEFAULT_MODEL_IMAGE=nvidia/nemotron-3.5-super-vl:free
OPENROUTER_API_KEY=YOUR_OPENROUTER_API_KEY

STRIPE_KEY=
STRIPE_SECRET=
STRIPE_WEBHOOK_SECRET=

CASHIER_CURRENCY=
CASHIER_CURRENCY_LOCALE=
STRIPE_PRICE_VIEW_MONTHLY=5000
STRIPE_PRICE_VIEW_YEARLY=48000
VITE_STRIPE_PRICE_VIEW_MONTHLY="${STRIPE_PRICE_VIEW_MONTHLY}"
VITE_STRIPE_PRICE_VIEW_YEARLY="${STRIPE_PRICE_VIEW_YEARLY}"
STRIPE_PRICE_AI_MONTHLY=
STRIPE_PRICE_AI_YEARLY=

```

- 💵 [Stripe + Cashier - Click aquí para ver la documentación](../docs/stripe.md)

#### `PostgreSQL`

```.env
DB_CONNECTION=pgsql
DB_HOST=db_postgres
DB_PORT=5432
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=Secret_Password123!
```
