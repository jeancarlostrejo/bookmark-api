# Bookmarks API (Laravel + Sanctum)

API para gestionar marcadores (bookmarks) con autenticación basada en tokens usando Laravel Sanctum. Los usuarios pueden registrarse, iniciar sesión, cerrar sesión y resetear su contraseña. Los usuarios autenticados administran únicamente sus propios bookmarks; las Policies de Laravel garantizan que no puedan acceder ni modificar recursos de otros usuarios.

## Características Clave
- Autenticación: tokens personales de Laravel Sanctum (Bearer Token).
- Autorización: Policies aplicadas a `Bookmark` para acceso solo del dueño.
- Rutas protegidas: endpoints bajo middleware `auth:sanctum` para proteger rutas.
- Recursos: CRUD de bookmarks con respuesta en JSON.

## Requisitos
- PHP 8.2+ y Composer.
- Base de datos (MySQL/PostgreSQL/SQLite) configurada en `.env`.

## Instalación y Puesta en Marcha
1. Clona o descarga el repositorio.

	 ```powershell
	 git clone https://github.com/tu-usuario/bookmarks-api.git
	 cd bookmarks-api
	 ```

2. Instala dependencias PHP.

	 ```powershell
	 composer install
	 ```

3. Copia el archivo de entorno y configura tus credenciales.

	 ```powershell
	 copy .env.example .env
	 # Edita .env y configura DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
	 ```

4. Genera la APP_KEY.

	 ```powershell
	 php artisan key:generate
	 ```

5. Ejecuta las migraciones (incluye la tabla de tokens personales de Sanctum y bookmarks).

	 ```powershell
	 php artisan migrate
	 ```

6. Inicia el servidor de desarrollo.

	 ```powershell
	 php artisan serve
	 # Servirá en http://127.0.0.1:8000
	 ```


Las rutas están definidas en [routes/api.php](routes/api.php).

---

## Autenticación con Sanctum (Tokens Personales)
Esta API usa tokens personales generados por Sanctum. Tras registrarte o iniciar sesión, recibirás un `access_token`. Debes enviarlo en el encabezado `Authorization` como `Bearer <access_token>` para acceder a rutas protegidas.

### Obtener el Usuario Autenticado
- Método: GET
- URL: `/api/user`
- Auth: `Bearer <access_token>`

Ejemplo (cURL - PowerShell):

```powershell
curl -X GET "http://127.0.0.1:8000/api/user" ^
	-H "Authorization: Bearer YOUR_ACCESS_TOKEN"
```

Respuesta (200):

```json
{
	"id": 1,
	"name": "Jean Carlos",
	"email": "jean@example.com",
	"created_at": "2026-01-08T14:32:10.000000Z",
	"updated_at": "2026-01-08T14:32:10.000000Z"
}
```

---

## Endpoints de Autenticación
Implementados en [app/Http/Controllers/AuthController.php](app/Http/Controllers/AuthController.php).

### Registro
- Método: POST
- URL: `/api/register`
- Body (JSON):

```json
{
	"name": "Jean",
	"email": "jean@example.com",
	"password": "secret123",
	"password_confirmation": "secret123"
}
```

Respuesta (201):

```json
{
	"user": {
		"id": 1,
		"name": "Jean",
		"email": "jean@example.com"
	},
	"access_token": "TOKEN_GENERADO_POR_SANCTUM",
	"token_type": "Bearer"
}
```

### Login
- Método: POST
- URL: `/api/login`
- Body (JSON):

```json
{
	"email": "jean@example.com",
	"password": "secret123"
}
```

Respuesta (200):

```json
{
	"user": {
		"id": 1,
		"name": "Jean",
		"email": "jean@example.com"
	},
	"access_token": "TOKEN_GENERADO_POR_SANCTUM",
	"token_type": "Bearer"
}
```

Errores:
- 401: `{ "message": "Invalid credentials" }`

### Logout
- Método: POST
- URL: `/api/logout`
- Auth: `Bearer <access_token>`

```powershell
curl -X POST "http://127.0.0.1:8000/api/logout" ^
	-H "Authorization: Bearer YOUR_ACCESS_TOKEN"
```

Respuesta (200):

```json
{ "message": "Successfully logged out" }
```

### Reset de Contraseña

#### Solicitar reset (enviar email)
- Método: POST
- URL: `/api/forgot-password`
- Body (JSON):

```json
{ "email": "jean@example.com" }
```

Respuesta (200):

```json
{ "message": "Password reset link sent" }
```

#### Confirmar reset
- Método: POST
- URL: `/api/reset-password`
- Body (JSON):

```json
{
	"token": "TOKEN_DE_RESET",
	"email": "jean@example.com",
	"password": "newSecret123",
	"password_confirmation": "newSecret123"
}
```

Respuesta (200):

```json
{ "message": "Password reset successful" }
```

---

## Endpoints de Bookmarks (Protegidos)

Todos requieren `Authorization: Bearer <access_token>`.

### Listar bookmarks (paginado)
- Método: GET
- URL: `/api/bookmarks`

```powershell
curl -X GET "http://127.0.0.1:8000/api/bookmarks" ^
	-H "Authorization: Bearer YOUR_ACCESS_TOKEN"
```

Respuesta (200) (formato estándar de recursos paginados):

```json
{
	"data": [
		{
			"id": 10,
			"title": "Laravel Docs",
			"url": "https://laravel.com/docs",
			"description": "Documentación oficial",
			"created_at": "08-01-26 14:00:00",
			"updated_at": "08-01-26 14:00:00"
		}
	],
	"links": { /* ... */ },
	"meta": { /* ... */ }
}
```

### Crear bookmark
- Método: POST
- URL: `/api/bookmarks`
- Body (JSON):

```json
{
	"title": "Laravel",
	"url": "https://laravel.com",
	"description": "Sitio oficial"
}
```

Respuesta (201):

```json
{
	"id": 11,
	"title": "Laravel",
	"url": "https://laravel.com",
	"description": "Sitio oficial",
	"created_at": "08-01-26 14:05:00",
	"updated_at": "08-01-26 14:05:00"
}
```

### Ver bookmark
- Método: GET
- URL: `/api/bookmarks/{bookmark}`

```powershell
curl -X GET "http://127.0.0.1:8000/api/bookmarks/11" ^
	-H "Authorization: Bearer YOUR_ACCESS_TOKEN"
```

Respuesta (200):

```json
{
	"id": 11,
	"title": "Laravel",
	"url": "https://laravel.com",
	"description": "Sitio oficial",
	"created_at": "08-01-26 14:05:00",
	"updated_at": "08-01-26 14:05:00"
}
```

### Actualizar bookmark
- Método: PATCH
- URL: `/api/bookmarks/{bookmark}`
- Body (JSON):

```json
{ "title": "Laravel Framework" }
```

Respuesta (200):

```json
{
	"id": 11,
	"title": "Laravel Framework",
	"url": "https://laravel.com",
	"description": "Sitio oficial",
	"created_at": "08-01-26 14:05:00",
	"updated_at": "08-01-26 14:06:00"
}
```

### Eliminar bookmark
- Método: DELETE
- URL: `/api/bookmarks/{bookmark}`

```powershell
curl -X DELETE "http://127.0.0.1:8000/api/bookmarks/11" ^
	-H "Authorization: Bearer YOUR_ACCESS_TOKEN"
```

Respuesta (204): cuerpo vacío.

---

## Autorización con Policies
Las Policies, definidas en [app/Policies/BookmarkPolicy.php](app/Policies/BookmarkPolicy.php), controlan que un usuario solo pueda `view`, `update` y `delete` sus propios bookmarks. El controlador usa `Gate::authorize(...)` antes de las operaciones sensibles.

Si intentas acceder a un bookmark de otro usuario:
- 403 Forbidden: `{ "message": "This action is unauthorized." }`

---