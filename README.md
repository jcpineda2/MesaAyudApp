# Mesa-AyudApp

**Mesa-AyudApp** es una aplicación web desarrollada con **Laravel 12**, **Livewire 3**, **Blade** y **Tailwind CSS 4** para gestionar una mesa de ayuda o sistema de soporte técnico interno.

El sistema permite registrar tickets, administrar usuarios, roles, permisos, personas, sedes, departamentos, cargos, equipos de soporte, asignaciones, comentarios, adjuntos e historial de eventos relacionados con cada ticket.

---

## Tabla de contenido

- [Características principales](#características-principales)
- [Tecnologías utilizadas](#tecnologías-utilizadas)
- [Paquetes y librerías](#paquetes-y-librerías)
- [Base de datos](#base-de-datos)
- [Requisitos previos](#requisitos-previos)
- [Instalación del proyecto](#instalación-del-proyecto)
- [Configuración del archivo `.env`](#configuración-del-archivo-env)
- [Variables del super administrador](#variables-del-super-administrador)
- [Migraciones y seeders](#migraciones-y-seeders)
- [Usuario inicial](#usuario-inicial)
- [Estructura funcional del sistema](#estructura-funcional-del-sistema)
- [Módulos principales](#módulos-principales)
- [Sistema de permisos](#sistema-de-permisos)
- [Comandos útiles](#comandos-útiles)
- [Recomendaciones para producción](#recomendaciones-para-producción)
- [Posibles mejoras para futuras versiones](#posibles-mejoras-para-futuras-versiones)

---

## Características principales

- Autenticación de usuarios.
- Administración de usuarios internos.
- Administración de roles y permisos.
- Control de acceso mediante middleware y directivas `@can`.
- Gestión de organizaciones, sedes, departamentos y cargos.
- Registro de personas asociadas a una organización.
- Gestión de equipos de soporte.
- Asignación de usuarios a equipos de soporte.
- Creación y seguimiento de tickets.
- Clasificación de tickets por tipo, categoría, estado, prioridad, impacto y urgencia.
- Registro de cambios de estado.
- Comentarios públicos e internos en tickets.
- Adjuntos vinculados a tickets y comentarios.
- Historial de eventos del ticket.
- Seeders para datos base, roles, permisos, catálogos y datos de prueba.
- Interfaz administrativa desarrollada con Blade, Livewire y Tailwind CSS.

---

## Tecnologías utilizadas

El proyecto está construido con las siguientes tecnologías:

| Tecnología | Uso |
|---|---|
| PHP 8.2+ | Lenguaje principal del backend |
| Laravel 12 | Framework principal |
| Livewire 3 | Componentes reactivos del panel administrativo |
| Blade | Motor de plantillas |
| Tailwind CSS 4 | Estilos de interfaz |
| Vite | Compilación de assets frontend |
| MariaDB / MySQL | Base de datos relacional recomendada |
| Composer | Gestión de dependencias PHP |
| NPM | Gestión de dependencias frontend |

---

## Paquetes y librerías

### Dependencias principales de PHP

Según el archivo `composer.json`, el proyecto utiliza:

```json
{
    "php": "^8.2",
    "laravel/framework": "^12.0",
    "laravel/tinker": "^2.10.1",
    "livewire/livewire": "^3.0"
}
```

### Dependencias de desarrollo PHP

```json
{
    "fakerphp/faker": "^1.23",
    "laravel/pail": "^1.2.2",
    "laravel/pint": "^1.24",
    "laravel/sail": "^1.41",
    "mockery/mockery": "^1.6",
    "nunomaduro/collision": "^8.6",
    "phpunit/phpunit": "^11.5.50"
}
```

### Dependencias frontend

Según el archivo `package.json`, el proyecto utiliza:

```json
{
    "@tailwindcss/vite": "^4.0.0",
    "axios": "^1.11.0",
    "concurrently": "^9.0.1",
    "laravel-vite-plugin": "^2.0.0",
    "tailwindcss": "^4.0.0",
    "vite": "^7.0.7"
}
```

---

## Base de datos

El proyecto está preparado para trabajar con las conexiones soportadas por Laravel, pero para el desarrollo actual se recomienda utilizar **MariaDB** o **MySQL**.

En el entorno de desarrollo del proyecto se utiliza:

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=php
```

Para una instalación nueva se recomienda crear una base de datos propia, por ejemplo:

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mesa_ayudapp
DB_USERNAME=root
DB_PASSWORD=
```

También puede utilizarse MySQL cambiando la conexión:

```env
DB_CONNECTION=mysql
```

> Importante: si se usa MariaDB, debe estar habilitada la extensión `pdo_mysql` en PHP.

---

## Requisitos previos

Antes de instalar el proyecto, asegúrese de contar con:

- PHP 8.2 o superior.
- Composer.
- Node.js y NPM.
- MariaDB o MySQL.
- Extensiones PHP comunes para Laravel:
  - `pdo_mysql`
  - `mbstring`
  - `openssl`
  - `tokenizer`
  - `xml`
  - `ctype`
  - `json`
  - `fileinfo`

---

## Instalación del proyecto

Clonar o copiar el proyecto en el entorno local.

Luego ingresar a la carpeta del proyecto:

```bash
cd Mesa-AyudApp
```

Instalar dependencias PHP:

```bash
composer install
```

Instalar dependencias frontend:

```bash
npm install
```

Copiar el archivo de entorno:

```bash
cp .env.example .env
```

Generar la clave de aplicación:

```bash
php artisan key:generate
```

Configurar la base de datos en el archivo `.env`.

Ejecutar migraciones y seeders:

```bash
php artisan migrate --seed
```

Compilar assets:

```bash
npm run build
```

Levantar el servidor local:

```bash
php artisan serve
```

Acceder desde el navegador:

```txt
http://127.0.0.1:8000
```

---

## Configuración del archivo `.env`

El archivo `.env.example` sirve como plantilla para crear el archivo `.env` real del proyecto.

Después de copiarlo, se deben ajustar principalmente estas variables:

```env
APP_NAME="Mesa-AyudApp"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
```

Configuración recomendada de base de datos para MariaDB:

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mesa_ayudapp
DB_USERNAME=root
DB_PASSWORD=
```

Configuración de sesión, cache y cola:

```env
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Configuración de correo para desarrollo:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="soporte@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Con `MAIL_MAILER=log`, los correos no se envían realmente. Se registran en los logs de Laravel. Para producción debe configurarse SMTP u otro servicio de correo.

---

## Variables del super administrador

El proyecto utiliza variables de entorno para crear el usuario inicial con rol **Super Administrador**.

Estas variables deben estar en el archivo `.env.example` y luego copiarse al archivo `.env`:

```env
SUPER_ADMIN_ORGANIZACION_ID=1
SUPER_ADMIN_DOCUMENTO=1234567
SUPER_ADMIN_NOMBRES=Administrador
SUPER_ADMIN_APELLIDOS=General
SUPER_ADMIN_EMAIL=admin@example.com
SUPER_ADMIN_USERNAME=admin
SUPER_ADMIN_PASSWORD=password
```

### Descripción de cada variable

| Variable | Descripción |
|---|---|
| `SUPER_ADMIN_ORGANIZACION_ID` | ID de la organización inicial asociada al super administrador. Actualmente el seeder crea o utiliza la organización base. Se mantiene esta variable como referencia para futuras mejoras o ajustes del seeder. |
| `SUPER_ADMIN_DOCUMENTO` | Número de documento de la persona asociada al usuario administrador. |
| `SUPER_ADMIN_NOMBRES` | Nombres de la persona administradora. |
| `SUPER_ADMIN_APELLIDOS` | Apellidos de la persona administradora. |
| `SUPER_ADMIN_EMAIL` | Correo electrónico del usuario administrador. |
| `SUPER_ADMIN_USERNAME` | Nombre de usuario para iniciar sesión. |
| `SUPER_ADMIN_PASSWORD` | Contraseña inicial del usuario administrador. |

### Recomendaciones importantes

En desarrollo se puede usar:

```env
SUPER_ADMIN_USERNAME=admin
SUPER_ADMIN_PASSWORD=password
```

En producción **no se debe usar** la contraseña `password`. Debe cambiarse por una contraseña segura antes de ejecutar los seeders:

```env
SUPER_ADMIN_PASSWORD=UnaClaveSeguraAqui
```

También se recomienda cambiar:

```env
SUPER_ADMIN_EMAIL=admin@example.com
```

por un correo real de la institución o empresa.

---

## Migraciones y seeders

El proyecto incluye migraciones para:

- Organizaciones.
- Sedes.
- Departamentos.
- Cargos.
- Personas.
- Usuarios.
- Roles.
- Permisos.
- Relación rol-permiso.
- Relación usuario-rol.
- Equipos de soporte.
- Integrantes de equipos.
- Catálogos de tickets.
- Tickets.
- Asignaciones de tickets.
- Comentarios.
- Archivos adjuntos.
- Historial de estados.
- Eventos de ticket.

Los seeders principales son:

| Seeder | Función |
|---|---|
| `TicketTipoSeeder` | Carga tipos base de tickets. |
| `TicketEstadoSeeder` | Carga estados base. |
| `TicketPrioridadSeeder` | Carga prioridades. |
| `TicketImpactoSeeder` | Carga impactos. |
| `TicketUrgenciaSeeder` | Carga urgencias. |
| `TipoComentarioSeeder` | Carga tipos de comentarios. |
| `TipoEventoTicketSeeder` | Carga tipos de eventos. |
| `RolBaseSeeder` | Carga roles principales. |
| `PermisoSeeder` | Carga permisos del sistema. |
| `RolPermisoSeeder` | Asigna permisos a roles. |
| `SuperAdministradorSeeder` | Crea el usuario super administrador. |
| `MesaAyudaDemoSeeder` | Carga datos de prueba para el sistema. |

Para reiniciar toda la base de datos en desarrollo:

```bash
php artisan migrate:fresh --seed
```

> Advertencia: `migrate:fresh` elimina todas las tablas y vuelve a crearlas. No debe ejecutarse en producción si ya existen datos reales.

---

## Usuario inicial

Si se mantienen los valores de ejemplo, el usuario inicial será:

```txt
Usuario: admin
Contraseña: password
```

Este usuario tendrá el rol:

```txt
Super Administrador
```

El rol **Super Administrador** tiene acceso total al sistema.

---

## Estructura funcional del sistema

El proyecto está organizado principalmente en:

```txt
app/
├── Http/
│   └── Middleware/
├── Livewire/
│   ├── Admin/
│   ├── Auth/
│   └── Forms/
├── Models/
└── Providers/

database/
├── factories/
├── migrations/
└── seeders/

resources/
└── views/
    ├── components/
    ├── layouts/
    └── livewire/

routes/
└── web.php
```

### Livewire

Los componentes Livewire se utilizan para las pantallas administrativas:

- Usuarios.
- Personas.
- Organizaciones.
- Sedes.
- Departamentos.
- Cargos.
- Equipos de soporte.
- Integrantes de equipos.
- Tickets.
- Catálogos de tickets.

### Form Objects

La carpeta:

```txt
app/Livewire/Forms
```

contiene los Form Objects utilizados para validar y manejar los datos de los formularios de Livewire.

---

## Módulos principales

### Seguridad

- Usuarios.
- Roles.
- Permisos.
- Asignación de roles a usuarios.
- Middleware de permisos.
- Directivas `@can` y `@canany` en la interfaz.

### Estructura institucional

- Organizaciones.
- Sedes.
- Departamentos.
- Cargos.
- Personas.

### Mesa de ayuda

- Tickets.
- Asignaciones.
- Comentarios.
- Adjuntos.
- Historial de estados.
- Eventos.

### Catálogos

- Tipos de ticket.
- Estados.
- Prioridades.
- Impactos.
- Urgencias.
- Categorías.
- Tipos de comentario.
- Tipos de evento.

---

## Sistema de permisos

El sistema utiliza permisos con la estructura:

```txt
modulo.accion
```

Ejemplos:

```txt
tickets.ver
tickets.crear
tickets.editar
tickets.eliminar
tickets.asignar
tickets.cambiar_estado
usuarios.ver
usuarios.crear
usuarios.editar
usuarios.eliminar
usuarios.asignar_roles
catalogos.ver
catalogos.crear
catalogos.editar
catalogos.eliminar
```

Las rutas están protegidas mediante middleware, por ejemplo:

```php
Route::get('/admin/tickets', TicketIndex::class)
    ->middleware('permiso:tickets,ver')
    ->name('admin.tickets.index');
```

En las vistas se utilizan directivas Blade:

```blade
@can('tickets.crear')
    <button>Nuevo ticket</button>
@endcan
```

```blade
@canany(['usuarios.ver', 'usuarios.asignar_roles'])
    {{-- opciones de seguridad --}}
@endcanany
```

---

## Comandos útiles

Limpiar caché de Laravel:

```bash
php artisan optimize:clear
```

Regenerar autoload de Composer:

```bash
composer dump-autoload
```

Ejecutar migraciones:

```bash
php artisan migrate
```

Ejecutar seeders:

```bash
php artisan db:seed
```

Recrear base de datos en desarrollo:

```bash
php artisan migrate:fresh --seed
```

Levantar servidor local:

```bash
php artisan serve
```

Compilar assets para desarrollo:

```bash
npm run dev
```

Compilar assets para producción:

```bash
npm run build
```

Ver logs en tiempo real con Laravel Pail:

```bash
php artisan pail
```

Ejecutar el flujo de desarrollo definido en `composer.json`:

```bash
composer run dev
```

---

## Recomendaciones para producción

Antes de desplegar en producción:

1. Cambiar `APP_ENV`:

```env
APP_ENV=production
```

2. Desactivar debug:

```env
APP_DEBUG=false
```

3. Configurar correctamente la URL:

```env
APP_URL=https://dominio-del-sistema.gov.py
```

4. Cambiar la contraseña del super administrador.

5. Configurar una base de datos real con usuario y contraseña seguros.

6. Configurar correo SMTP real.

7. Ejecutar migraciones sin `migrate:fresh`:

```bash
php artisan migrate --force
```

8. Compilar assets:

```bash
npm run build
```

9. Optimizar Laravel:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

10. Configurar permisos correctos en carpetas:

```txt
storage/
bootstrap/cache/
```

11. Crear enlace simbólico de storage si se utilizarán archivos públicos:

```bash
php artisan storage:link
```

---

## Posibles mejoras para futuras versiones

El proyecto ya cuenta con una base funcional. Para futuras versiones se podrían agregar las siguientes mejoras:

### Dashboard operativo

- Tickets abiertos.
- Tickets cerrados.
- Tickets vencidos.
- Tickets por prioridad.
- Tickets por estado.
- Tickets por técnico.
- Promedio de resolución.
- Tickets sin asignar.

### SLA

Agregar acuerdos de nivel de servicio:

- Tiempo máximo de primera respuesta.
- Tiempo máximo de resolución.
- Alertas de vencimiento.
- Indicador de SLA cumplido o vencido.

### Notificaciones

- Notificación por correo al crear un ticket.
- Notificación al técnico asignado.
- Notificación al cambiar estado.
- Notificación al agregar comentario.
- Notificación al cerrar ticket.

### Reglas avanzadas de estado

Controlar transiciones válidas, por ejemplo:

```txt
Abierto -> Asignado
Asignado -> En proceso
En proceso -> Resuelto
Resuelto -> Cerrado
Cerrado -> Reabierto
```

Y bloquear transiciones inválidas.

### Auditoría

- Registro detallado de cambios.
- Historial de edición de tickets.
- Historial de cambios en usuarios, roles y permisos.

### Reportes

- Reportes por fechas.
- Reportes por técnico.
- Reportes por departamento.
- Reportes por categoría.
- Exportación a Excel o PDF.

### Encuestas de satisfacción

- Encuesta al cerrar ticket.
- Puntaje de atención.
- Comentarios del solicitante.
- Métricas de satisfacción.

### Portal del solicitante

- Vista pública o interna para crear tickets.
- Seguimiento del estado del ticket.
- Respuesta a comentarios.
- Adjuntos del solicitante.

### Base de conocimientos

- Artículos de solución frecuente.
- Preguntas frecuentes.
- Vinculación de artículos a tickets.

### Mejoras de seguridad

- Doble factor de autenticación.
- Bloqueo por intentos fallidos.
- Políticas de contraseña.
- Registro de sesiones activas.

### Mejoras visuales

- Dashboard con gráficos.
- Modo oscuro completo.
- Sidebar responsive más avanzado.
- Modales personalizados para confirmaciones.
- Componentes Blade reutilizables.

### Integraciones

- LDAP o Active Directory.
- Correo institucional.
- Microsoft Exchange.
- Telegram o WhatsApp institucional.
- Inventario de activos.

---

## Estado actual del proyecto

El sistema se encuentra en una etapa funcional para pruebas internas, con módulos principales y# Mesa-AyudApp

**Mesa-AyudApp** es una aplicación web desarrollada con **Laravel 12**, **Livewire 3**, **Blade** y **Tailwind CSS 4** para gestionar una mesa de ayuda o sistema de soporte técnico interno.

El sistema permite registrar tickets, administrar usuarios, roles, permisos, personas, sedes, departamentos, cargos, equipos de soporte, asignaciones, comentarios, adjuntos e historial de eventos relacionados con cada ticket.

---

## Tabla de contenido

- [Características principales](#características-principales)
- [Tecnologías utilizadas](#tecnologías-utilizadas)
- [Paquetes y librerías](#paquetes-y-librerías)
- [Base de datos](#base-de-datos)
- [Requisitos previos](#requisitos-previos)
- [Instalación del proyecto](#instalación-del-proyecto)
- [Configuración del archivo `.env`](#configuración-del-archivo-env)
- [Variables del super administrador](#variables-del-super-administrador)
- [Migraciones y seeders](#migraciones-y-seeders)
- [Usuario inicial](#usuario-inicial)
- [Estructura funcional del sistema](#estructura-funcional-del-sistema)
- [Módulos principales](#módulos-principales)
- [Sistema de permisos](#sistema-de-permisos)
- [Comandos útiles](#comandos-útiles)
- [Recomendaciones para producción](#recomendaciones-para-producción)
- [Posibles mejoras para futuras versiones](#posibles-mejoras-para-futuras-versiones)

---

## Características principales

- Autenticación de usuarios.
- Administración de usuarios internos.
- Administración de roles y permisos.
- Control de acceso mediante middleware y directivas `@can`.
- Gestión de organizaciones, sedes, departamentos y cargos.
- Registro de personas asociadas a una organización.
- Gestión de equipos de soporte.
- Asignación de usuarios a equipos de soporte.
- Creación y seguimiento de tickets.
- Clasificación de tickets por tipo, categoría, estado, prioridad, impacto y urgencia.
- Registro de cambios de estado.
- Comentarios públicos e internos en tickets.
- Adjuntos vinculados a tickets y comentarios.
- Historial de eventos del ticket.
- Seeders para datos base, roles, permisos, catálogos y datos de prueba.
- Interfaz administrativa desarrollada con Blade, Livewire y Tailwind CSS.

---

## Tecnologías utilizadas

El proyecto está construido con las siguientes tecnologías:

| Tecnología | Uso |
|---|---|
| PHP 8.2+ | Lenguaje principal del backend |
| Laravel 12 | Framework principal |
| Livewire 3 | Componentes reactivos del panel administrativo |
| Blade | Motor de plantillas |
| Tailwind CSS 4 | Estilos de interfaz |
| Vite | Compilación de assets frontend |
| MariaDB / MySQL | Base de datos relacional recomendada |
| Composer | Gestión de dependencias PHP |
| NPM | Gestión de dependencias frontend |

---

## Paquetes y librerías

### Dependencias principales de PHP

Según el archivo `composer.json`, el proyecto utiliza:

```json
{
    "php": "^8.2",
    "laravel/framework": "^12.0",
    "laravel/tinker": "^2.10.1",
    "livewire/livewire": "^3.0"
}
```

### Dependencias de desarrollo PHP

```json
{
    "fakerphp/faker": "^1.23",
    "laravel/pail": "^1.2.2",
    "laravel/pint": "^1.24",
    "laravel/sail": "^1.41",
    "mockery/mockery": "^1.6",
    "nunomaduro/collision": "^8.6",
    "phpunit/phpunit": "^11.5.50"
}
```

### Dependencias frontend

Según el archivo `package.json`, el proyecto utiliza:

```json
{
    "@tailwindcss/vite": "^4.0.0",
    "axios": "^1.11.0",
    "concurrently": "^9.0.1",
    "laravel-vite-plugin": "^2.0.0",
    "tailwindcss": "^4.0.0",
    "vite": "^7.0.7"
}
```

---

## Base de datos

El proyecto está preparado para trabajar con las conexiones soportadas por Laravel, pero para el desarrollo actual se recomienda utilizar **MariaDB** o **MySQL**.

En el entorno de desarrollo del proyecto se utiliza:

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=php
```

Para una instalación nueva se recomienda crear una base de datos propia, por ejemplo:

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mesa_ayudapp
DB_USERNAME=root
DB_PASSWORD=
```

También puede utilizarse MySQL cambiando la conexión:

```env
DB_CONNECTION=mysql
```

> Importante: si se usa MariaDB, debe estar habilitada la extensión `pdo_mysql` en PHP.

---

## Requisitos previos

Antes de instalar el proyecto, asegúrese de contar con:

- PHP 8.2 o superior.
- Composer.
- Node.js y NPM.
- MariaDB o MySQL.
- Extensiones PHP comunes para Laravel:
  - `pdo_mysql`
  - `mbstring`
  - `openssl`
  - `tokenizer`
  - `xml`
  - `ctype`
  - `json`
  - `fileinfo`

---

## Instalación del proyecto

Clonar o copiar el proyecto en el entorno local.

Luego ingresar a la carpeta del proyecto:

```bash
cd Mesa-AyudApp
```

Instalar dependencias PHP:

```bash
composer install
```

Instalar dependencias frontend:

```bash
npm install
```

Copiar el archivo de entorno:

```bash
cp .env.example .env
```

Generar la clave de aplicación:

```bash
php artisan key:generate
```

Configurar la base de datos en el archivo `.env`.

Ejecutar migraciones y seeders:

```bash
php artisan migrate --seed
```

Compilar assets:

```bash
npm run build
```

Levantar el servidor local:

```bash
php artisan serve
```

Acceder desde el navegador:

```txt
http://127.0.0.1:8000
```

---

## Configuración del archivo `.env`

El archivo `.env.example` sirve como plantilla para crear el archivo `.env` real del proyecto.

Después de copiarlo, se deben ajustar principalmente estas variables:

```env
APP_NAME="Mesa-AyudApp"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
```

Configuración recomendada de base de datos para MariaDB:

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mesa_ayudapp
DB_USERNAME=root
DB_PASSWORD=
```

Configuración de sesión, cache y cola:

```env
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Configuración de correo para desarrollo:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="soporte@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Con `MAIL_MAILER=log`, los correos no se envían realmente. Se registran en los logs de Laravel. Para producción debe configurarse SMTP u otro servicio de correo.

---

## Variables del super administrador

El proyecto utiliza variables de entorno para crear el usuario inicial con rol **Super Administrador**.

Estas variables deben estar en el archivo `.env.example` y luego copiarse al archivo `.env`:

```env
SUPER_ADMIN_ORGANIZACION_ID=1
SUPER_ADMIN_DOCUMENTO=1234567
SUPER_ADMIN_NOMBRES=Administrador
SUPER_ADMIN_APELLIDOS=General
SUPER_ADMIN_EMAIL=admin@example.com
SUPER_ADMIN_USERNAME=admin
SUPER_ADMIN_PASSWORD=password
```

### Descripción de cada variable

| Variable | Descripción |
|---|---|
| `SUPER_ADMIN_ORGANIZACION_ID` | ID de la organización inicial asociada al super administrador. Actualmente el seeder crea o utiliza la organización base. Se mantiene esta variable como referencia para futuras mejoras o ajustes del seeder. |
| `SUPER_ADMIN_DOCUMENTO` | Número de documento de la persona asociada al usuario administrador. |
| `SUPER_ADMIN_NOMBRES` | Nombres de la persona administradora. |
| `SUPER_ADMIN_APELLIDOS` | Apellidos de la persona administradora. |
| `SUPER_ADMIN_EMAIL` | Correo electrónico del usuario administrador. |
| `SUPER_ADMIN_USERNAME` | Nombre de usuario para iniciar sesión. |
| `SUPER_ADMIN_PASSWORD` | Contraseña inicial del usuario administrador. |

### Recomendaciones importantes

En desarrollo se puede usar:

```env
SUPER_ADMIN_USERNAME=admin
SUPER_ADMIN_PASSWORD=password
```

En producción **no se debe usar** la contraseña `password`. Debe cambiarse por una contraseña segura antes de ejecutar los seeders:

```env
SUPER_ADMIN_PASSWORD=UnaClaveSeguraAqui
```

También se recomienda cambiar:

```env
SUPER_ADMIN_EMAIL=admin@example.com
```

por un correo real de la institución o empresa.

---

## Migraciones y seeders

El proyecto incluye migraciones para:

- Organizaciones.
- Sedes.
- Departamentos.
- Cargos.
- Personas.
- Usuarios.
- Roles.
- Permisos.
- Relación rol-permiso.
- Relación usuario-rol.
- Equipos de soporte.
- Integrantes de equipos.
- Catálogos de tickets.
- Tickets.
- Asignaciones de tickets.
- Comentarios.
- Archivos adjuntos.
- Historial de estados.
- Eventos de ticket.

Los seeders principales son:

| Seeder | Función |
|---|---|
| `TicketTipoSeeder` | Carga tipos base de tickets. |
| `TicketEstadoSeeder` | Carga estados base. |
| `TicketPrioridadSeeder` | Carga prioridades. |
| `TicketImpactoSeeder` | Carga impactos. |
| `TicketUrgenciaSeeder` | Carga urgencias. |
| `TipoComentarioSeeder` | Carga tipos de comentarios. |
| `TipoEventoTicketSeeder` | Carga tipos de eventos. |
| `RolBaseSeeder` | Carga roles principales. |
| `PermisoSeeder` | Carga permisos del sistema. |
| `RolPermisoSeeder` | Asigna permisos a roles. |
| `SuperAdministradorSeeder` | Crea el usuario super administrador. |
| `MesaAyudaDemoSeeder` | Carga datos de prueba para el sistema. |

Para reiniciar toda la base de datos en desarrollo:

```bash
php artisan migrate:fresh --seed
```

> Advertencia: `migrate:fresh` elimina todas las tablas y vuelve a crearlas. No debe ejecutarse en producción si ya existen datos reales.

---

## Usuario inicial

Si se mantienen los valores de ejemplo, el usuario inicial será:

```txt
Usuario: admin
Contraseña: password
```

Este usuario tendrá el rol:

```txt
Super Administrador
```

El rol **Super Administrador** tiene acceso total al sistema.

---

## Estructura funcional del sistema

El proyecto está organizado principalmente en:

```txt
app/
├── Http/
│   └── Middleware/
├── Livewire/
│   ├── Admin/
│   ├── Auth/
│   └── Forms/
├── Models/
└── Providers/

database/
├── factories/
├── migrations/
└── seeders/

resources/
└── views/
    ├── components/
    ├── layouts/
    └── livewire/

routes/
└── web.php
```

### Livewire

Los componentes Livewire se utilizan para las pantallas administrativas:

- Usuarios.
- Personas.
- Organizaciones.
- Sedes.
- Departamentos.
- Cargos.
- Equipos de soporte.
- Integrantes de equipos.
- Tickets.
- Catálogos de tickets.

### Form Objects

La carpeta:

```txt
app/Livewire/Forms
```

contiene los Form Objects utilizados para validar y manejar los datos de los formularios de Livewire.

---

## Módulos principales

### Seguridad

- Usuarios.
- Roles.
- Permisos.
- Asignación de roles a usuarios.
- Middleware de permisos.
- Directivas `@can` y `@canany` en la interfaz.

### Estructura institucional

- Organizaciones.
- Sedes.
- Departamentos.
- Cargos.
- Personas.

### Mesa de ayuda

- Tickets.
- Asignaciones.
- Comentarios.
- Adjuntos.
- Historial de estados.
- Eventos.

### Catálogos

- Tipos de ticket.
- Estados.
- Prioridades.
- Impactos.
- Urgencias.
- Categorías.
- Tipos de comentario.
- Tipos de evento.

---

## Sistema de permisos

El sistema utiliza permisos con la estructura:

```txt
modulo.accion
```

Ejemplos:

```txt
tickets.ver
tickets.crear
tickets.editar
tickets.eliminar
tickets.asignar
tickets.cambiar_estado
usuarios.ver
usuarios.crear
usuarios.editar
usuarios.eliminar
usuarios.asignar_roles
catalogos.ver
catalogos.crear
catalogos.editar
catalogos.eliminar
```

Las rutas están protegidas mediante middleware, por ejemplo:

```php
Route::get('/admin/tickets', TicketIndex::class)
    ->middleware('permiso:tickets,ver')
    ->name('admin.tickets.index');
```

En las vistas se utilizan directivas Blade:

```blade
@can('tickets.crear')
    <button>Nuevo ticket</button>
@endcan
```

```blade
@canany(['usuarios.ver', 'usuarios.asignar_roles'])
    {{-- opciones de seguridad --}}
@endcanany
```

---

## Comandos útiles

Limpiar caché de Laravel:

```bash
php artisan optimize:clear
```

Regenerar autoload de Composer:

```bash
composer dump-autoload
```

Ejecutar migraciones:

```bash
php artisan migrate
```

Ejecutar seeders:

```bash
php artisan db:seed
```

Recrear base de datos en desarrollo:

```bash
php artisan migrate:fresh --seed
```

Levantar servidor local:

```bash
php artisan serve
```

Compilar assets para desarrollo:

```bash
npm run dev
```

Compilar assets para producción:

```bash
npm run build
```

Ver logs en tiempo real con Laravel Pail:

```bash
php artisan pail
```

Ejecutar el flujo de desarrollo definido en `composer.json`:

```bash
composer run dev
```

---

## Recomendaciones para producción

Antes de desplegar en producción:

1. Cambiar `APP_ENV`:

```env
APP_ENV=production
```

2. Desactivar debug:

```env
APP_DEBUG=false
```

3. Configurar correctamente la URL:

```env
APP_URL=https://dominio-del-sistema.gov.py
```

4. Cambiar la contraseña del super administrador.

5. Configurar una base de datos real con usuario y contraseña seguros.

6. Configurar correo SMTP real.

7. Ejecutar migraciones sin `migrate:fresh`:

```bash
php artisan migrate --force
```

8. Compilar assets:

```bash
npm run build
```

9. Optimizar Laravel:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

10. Configurar permisos correctos en carpetas:

```txt
storage/
bootstrap/cache/
```

11. Crear enlace simbólico de storage si se utilizarán archivos públicos:

```bash
php artisan storage:link
```

---

## Posibles mejoras para futuras versiones

El proyecto ya cuenta con una base funcional. Para futuras versiones se podrían agregar las siguientes mejoras:

### Dashboard operativo

- Tickets abiertos.
- Tickets cerrados.
- Tickets vencidos.
- Tickets por prioridad.
- Tickets por estado.
- Tickets por técnico.
- Promedio de resolución.
- Tickets sin asignar.

### SLA

Agregar acuerdos de nivel de servicio:

- Tiempo máximo de primera respuesta.
- Tiempo máximo de resolución.
- Alertas de vencimiento.
- Indicador de SLA cumplido o vencido.

### Notificaciones

- Notificación por correo al crear un ticket.
- Notificación al técnico asignado.
- Notificación al cambiar estado.
- Notificación al agregar comentario.
- Notificación al cerrar ticket.

### Reglas avanzadas de estado

Controlar transiciones válidas, por ejemplo:

```txt
Abierto -> Asignado
Asignado -> En proceso
En proceso -> Resuelto
Resuelto -> Cerrado
Cerrado -> Reabierto
```

Y bloquear transiciones inválidas.

### Auditoría

- Registro detallado de cambios.
- Historial de edición de tickets.
- Historial de cambios en usuarios, roles y permisos.

### Reportes

- Reportes por fechas.
- Reportes por técnico.
- Reportes por departamento.
- Reportes por categoría.
- Exportación a Excel o PDF.

### Encuestas de satisfacción

- Encuesta al cerrar ticket.
- Puntaje de atención.
- Comentarios del solicitante.
- Métricas de satisfacción.

### Portal del solicitante

- Vista pública o interna para crear tickets.
- Seguimiento del estado del ticket.
- Respuesta a comentarios.
- Adjuntos del solicitante.

### Base de conocimientos

- Artículos de solución frecuente.
- Preguntas frecuentes.
- Vinculación de artículos a tickets.

### Mejoras de seguridad

- Doble factor de autenticación.
- Bloqueo por intentos fallidos.
- Políticas de contraseña.
- Registro de sesiones activas.

### Mejoras visuales

- Dashboard con gráficos.
- Modo oscuro completo.
- Sidebar responsive más avanzado.
- Modales personalizados para confirmaciones.
- Componentes Blade reutilizables.

### Integraciones

- LDAP o Active Directory.
- Correo institucional.
- Microsoft Exchange.
- Telegram o WhatsApp institucional.
- Inventario de activos.

---

## Estado actual del proyecto

El sistema se encuentra en una etapa funcional para pruebas internas, con módulos principales ya implementados.

Antes de considerarlo listo para producción, se recomienda completar:

- Blindaje de métodos Livewire con autorización interna.
- Transacciones en acciones críticas.
- Reglas formales de cambio de estado.
- Validación de coherencia por organización, sede, departamento y equipo.
- Dashboard operativo.
- Configuración real de correo.
- Revisión de seguridad para producción.

---

## Licencia

Proyecto desarrollado sobre Laravel. La licencia final dependerá de la política interna de la institución o empresa que utilice el sistema.a implementados.

Antes de considerarlo listo para producción, se recomienda completar:

- Blindaje de métodos Livewire con autorización interna.
- Transacciones en acciones críticas.
- Reglas formales de cambio de estado.
- Validación de coherencia por organización, sede, departamento y equipo.
- Dashboard operativo.
- Configuración real de correo.
- Revisión de seguridad para producción.

---

## Licencia

Proyecto desarrollado sobre Laravel. La licencia final dependerá de la política interna de la institución o empresa que utilice el sistema.
