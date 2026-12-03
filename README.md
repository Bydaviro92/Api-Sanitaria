# API del Servicio Público de Salud

API REST de demostración desarrollada con Laravel 13 para gestionar pacientes, profesionales sanitarios, citas e historias clínicas. Todos los datos de ejemplo son ficticios; no debe usarse con información médica real.

## Requisitos

- PHP 8.3 o superior
- Composer
- SQLite
- Postman Desktop para importar y ejecutar las verificaciones

## Puesta en marcha

Desde PowerShell, en la raíz del proyecto:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Si todavía no existe `database\database.sqlite`:

```powershell
New-Item -ItemType File database\database.sqlite
```

Crear el esquema y los datos ficticios:

```powershell
php artisan migrate --seed
php artisan serve
```

La API queda disponible en `http://127.0.0.1:8000`.

## Cuentas de demostración

Todas las cuentas seed usan la contraseña `password`:

| Rol | Correo |
| --- | --- |
| Administrador | `admin@salud.local` |
| Profesional | `profesional@salud.local` |
| Paciente | `paciente@salud.local` |

Son credenciales locales únicamente. No se deben reutilizar en producción.

## Autenticación y respuestas

La autenticación usa tokens bearer de Laravel Sanctum. La API no habilita autenticación por sesión. Inicia sesión en `POST /api/v1/login` con `email`, `password` y `device_name`; envía el token recibido en `Authorization: Bearer <token>`. `DELETE /api/v1/logout` revoca el token actual.

Las respuestas siguen este formato:

```json
{
  "success": true,
  "message": "Paciente consultado.",
  "data": {}
}
```

Los errores usan `success: false`, `message` y, cuando aplica, `errors`. Se emplean códigos HTTP como `401`, `403`, `404`, `409` y `422`.

## Endpoints

Prefijo común: `/api/v1`.

| Recurso | Operaciones |
| --- | --- |
| Autenticación | `POST /login`, `GET /me`, `DELETE /logout` |
| Pacientes | `GET`, `POST /patients`; `GET`, `PUT`, `PATCH`, `DELETE /patients/{patient}` |
| Profesionales | `GET`, `POST /professionals`; `GET`, `PUT`, `PATCH`, `DELETE /professionals/{professional}` |
| Citas | `GET`, `POST /appointments`; `GET`, `PUT`, `PATCH`, `DELETE /appointments/{appointment}` |
| Historias clínicas | `GET /medical-records`, `GET /medical-records/{medicalRecord}`, `POST /medical-records` |
| Acceso del paciente | `GET /my/patient`, `GET /my/appointments`, `GET /my/medical-records` |

Los pacientes solo ven sus propios datos, citas e historias. Los profesionales pueden gestionar pacientes y citas propias, y consultar o crear historias clínicas asociadas a su perfil. Las historias clínicas son de solo lectura una vez creadas. Los administradores pueden gestionar profesionales y consultar todos los registros.

## Postman

Importa estos dos archivos en Postman:

- `postman/sanidad-api.postman_collection.json`
- `postman/sanidad-api.postman_environment.json`

Selecciona el entorno **Sanidad API - local** y ejecuta la colección completa en Collection Runner, en orden. Las pruebas verifican estados HTTP, formato JSON, autenticación, permisos y operaciones CRUD; los scripts guardan automáticamente los tokens e identificadores necesarios.

Si quieres repetir la colección desde una base limpia:

```powershell
php artisan migrate:fresh --seed
```
