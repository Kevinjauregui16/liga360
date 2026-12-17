# Liga360

Plataforma para administrar ligas y torneos de fútbol.

- **Administrador de liga**: equipos, representantes, torneos, inscripciones, jornadas, partidos, resultados, estadísticas y sanciones.
- **Representante de equipo**: sus equipos, jugadores y plantillas, y los torneos en los que participa.
- **Público general** (sin autenticación): cada torneo tendrá un enlace público (`torneos.token_publico`) con calendario, resultados, tabla de posiciones, goleadores, estadísticas y sanciones.

> Estado actual: **MVP etapa 1**. Ya están la base de datos, los modelos, las reglas de integridad y la infraestructura de autenticación y autorización. Todavía no hay pantallas de administración ni de login.

## Tecnologías

| Componente | Versión |
|---|---|
| PHP | 8.4 (mínimo 8.3) |
| Laravel | 13.x |
| MySQL | 8.0.16+ (probado con 9.6). Se necesita soporte de `CHECK` |
| Blade + Tailwind CSS 4 + Vite 8 | (sin Bootstrap) |
| laravel/sanctum | 4.5 |
| spatie/laravel-permission | 8.6 |
| ibex/crud-generator (dev) | 2.1.9 (soporta Laravel 10–13) |

## Requisitos

PHP 8.3+ con las extensiones `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `bcmath` y `fileinfo`; Composer 2; Node.js 20+ con npm, y MySQL 8.0.16 o superior.

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build          # o: npm run dev
```

### Base de datos

```sql
CREATE DATABASE liga360 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE liga360_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; -- para las pruebas
```

`.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=liga360
DB_USERNAME=root
DB_PASSWORD=
```

Las pruebas (`phpunit.xml`) usan MySQL con la base `liga360_testing`, no SQLite, para que se comprueben de verdad las llaves foráneas y los `CHECK`.

### Comandos

```bash
php artisan migrate               # migraciones
php artisan db:seed               # roles/permisos, liga de prueba y administrador
php artisan migrate:fresh --seed  # reconstruir todo desde cero
php artisan serve                 # http://localhost:8000
composer run dev                  # servidor + cola + logs + Vite en paralelo
php artisan test                  # pruebas
```

**Usuario administrador inicial**: tiene el rol `administrador` en la liga «Liga de Prueba (datos de ejemplo)». Sus credenciales se definen en `.env` (archivo que no se versiona):

```dotenv
LIGA360_ADMIN_CORREO=admin@liga360.test
LIGA360_ADMIN_CONTRASENA=password
```

Si no las defines, se usan esos valores por defecto (solo para desarrollo). No escribas credenciales reales en el código. Las pruebas usan siempre los valores por defecto (`phpunit.xml`).

## Estructura de la base de datos

Convenciones: nombres en español, `snake_case`, sin acentos; PK `id`; FK `entidad_id`; `created_at`/`updated_at`. Los estados se guardan como `varchar` y en los modelos se convierten a *enums* de PHP (`app/Enums`).

| Tabla | Columnas | Restricciones |
|---|---|---|
| `ligas` | nombre, slug, activa | `slug` UNIQUE |
| `usuarios` | liga_id, nombre, correo, contrasena, telefono, activo, token_recordar | `correo` UNIQUE; `liga_id` nullable (solo superadministrador) |
| `equipos` | liga_id, nombre, escudo, categoria, descripcion, activo | índice (liga_id, activo) |
| `representantes_equipos` | equipo_id, usuario_id, principal | UNIQUE (equipo_id, usuario_id) |
| `jugadores` | liga_id, nombres, apellidos, fecha_nacimiento, fotografia | índice (liga_id, apellidos, nombres) |
| `equipos_jugadores` | equipo_id, jugador_id, fecha_ingreso, fecha_baja, activo | CHECK fecha_baja ≥ fecha_ingreso |
| `torneos` | liga_id, nombre, slug, token_publico, fecha_inicio, fecha_fin, formato, puntos_victoria (3), puntos_empate (1), puntos_derrota (0), estado | `token_publico` UNIQUE; UNIQUE (liga_id, slug); CHECK fecha_fin ≥ fecha_inicio |
| `torneos_equipos` | torneo_id, equipo_id, estado | UNIQUE (torneo_id, equipo_id) |
| `torneos_jugadores` | torneo_equipo_id, jugador_id, numero_camiseta, posicion, estado | UNIQUE (torneo_equipo_id, jugador_id); UNIQUE (torneo_equipo_id, numero_camiseta) |
| `jornadas` | torneo_id, numero, nombre, fecha | UNIQUE (torneo_id, numero) |
| `partidos` | jornada_id, equipo_local_id, equipo_visitante_id (FK a `torneos_equipos`), goles_local, goles_visitante, fecha_hora, ubicacion, estado, observaciones | CHECK local ≠ visitante |
| `estadisticas_jugadores` | partido_id, torneo_jugador_id, goles, asistencias, tarjetas_amarillas, tarjetas_rojas | UNIQUE (partido_id, torneo_jugador_id) |
| `sanciones` | torneo_id, torneo_jugador_id, partido_id (nullable), tipo, motivo, partidos_suspension, partidos_cumplidos, estado | CHECK cumplidos ≤ suspension |

**Valores de los enums**

- `torneos.estado`: `configuracion`, `inscripciones`, `en_curso`, `finalizado`
- `torneos.formato`: `liga`, `eliminacion_directa`, `liga_y_eliminacion`
- `torneos_equipos.estado`: `inscrito`, `retirado`
- `torneos_jugadores.estado`: `activo`, `baja`
- `torneos_jugadores.posicion`: `portero`, `defensa`, `mediocampista`, `delantero`
- `partidos.estado`: `programado`, `jugado`, `aplazado`, `cancelado`
- `sanciones.tipo`: `tarjeta_roja`, `acumulacion_amarillas`, `disciplinaria`, `otra`
- `sanciones.estado`: `pendiente`, `cumplida`, `cancelada`

**Borrado y conservación del historial**: las tablas con historial (partidos, estadísticas, sanciones, plantillas) usan `RESTRICT`. Un torneo o un equipo que ya tiene partidos no se puede borrar; en su lugar se desactiva con `activo` o `estado`. Solo se borran en cascada los registros que no significan nada sin su padre: inscripciones y jornadas de un torneo que aún no tiene partidos, asignaciones de representantes y el historial de pertenencia de un jugador eliminado.

**Tablas de infraestructura**: `sessions`, `password_reset_tokens`, `cache*`, `jobs*`, `migrations` y las de Spatie (`roles`, `permissions`, `model_has_*`, `role_has_permissions`) conservan sus nombres originales. Laravel y los paquetes las consultan con columnas fijas (`user_id`, `email`, `name`, `guard_name`…) y traducirlas obligaría a sobrescribir código interno.

## Relaciones principales

| Modelo | Relaciones |
|---|---|
| `Liga` | `usuarios`, `equipos`, `jugadores`, `torneos` (hasMany) |
| `Usuario` | `liga` · `equiposRepresentados` (belongsToMany) · `asignacionesRepresentante` (hasMany) |
| `Equipo` | `liga` · `representantes` (belongsToMany Usuario) · `asignacionesRepresentantes` · `jugadores` / `jugadoresActivos` (belongsToMany vía `equipos_jugadores`) · `historialJugadores` · `inscripciones` · `torneos` |
| `Jugador` | `liga` · `equipos` · `historialEquipos` · `participacionesTorneos` |
| `Torneo` | `liga` · `inscripciones` · `equipos` · `jugadoresInscritos` (hasManyThrough) · `jornadas` · `partidos` (hasManyThrough) · `sanciones` |
| `TorneoEquipo` | `torneo` · `equipo` · `plantilla` · `jugadores` · `partidosComoLocal` · `partidosComoVisitante` |
| `TorneoJugador` | `torneoEquipo` · `jugador` · `estadisticas` · `sanciones` |
| `Jornada` | `torneo` · `partidos` |
| `Partido` | `jornada` · `equipoLocal` · `equipoVisitante` (TorneoEquipo) · `estadisticas` · `sanciones` · scope `jugados()` |
| `EstadisticaJugador` | `partido` · `torneoJugador` |
| `Sancion` | `torneo` · `torneoJugador` · `partido` |
| `RepresentanteEquipo`, `EquipoJugador` | modelos *pivot* con `id` propio |

### Reglas de negocio (observers en `app/Observers`)

Las reglas que no se pueden expresar con una restricción SQL sencilla se validan en el evento `saving`. Si una falla se lanza una `ValidationException` con mensajes por campo, sin importar desde dónde se guarde el registro: controlador, API, seeder o tinker.

- Los dos equipos de un partido deben estar inscritos en el torneo de su jornada, y deben ser distintos.
- Solo un partido `jugado` tiene marcador, y debe tenerlo completo. Así los partidos programados, aplazados o cancelados nunca cuentan para la tabla de posiciones; para calcularla se usa `Partido::jugados()`.
- Las estadísticas solo se registran en partidos jugados y para jugadores de alguno de los dos equipos (máximo 2 amarillas y 1 roja por partido).
- Un jugador entra en una plantilla solo si pertenece activamente al equipo, y solo puede estar en una plantilla por torneo.
- Equipos, jugadores, representantes y torneos deben ser de la misma liga.
- Historial de pertenencia: no puede haber dos altas activas del mismo jugador en el mismo equipo, la baja no puede ser anterior al ingreso, y un registro con baja no puede seguir activo.
- Cada equipo tiene como máximo un representante principal.
- Una sanción debe ser del mismo torneo que el jugador y que el partido, y los partidos cumplidos no pueden superar los de suspensión.
- Al crear un torneo se generan automáticamente el `slug` y un `token_publico` aleatorio de 40 caracteres.

Las estadísticas generales (tabla de posiciones, goleadores, tarjetas) **no se guardan**: se calculan a partir de `partidos` jugados y `estadisticas_jugadores`.

## Autenticación (Sanctum) y autorización (Spatie)

**Autenticación** identifica quién es el usuario (sesión web y Sanctum). **Autorización** decide qué puede hacer (roles y permisos de Spatie, más el contexto de liga).

### Autenticación: sesión y Laravel Sanctum

- `config/auth.php`: guard `web` (sesión) con el provider `usuarios` → `App\Models\Usuario`.
- `Usuario` usa columnas en español: `$authPasswordName = 'contrasena'` y `$rememberTokenName = 'token_recordar'`. Para iniciar sesión, la clave de la contraseña sigue siendo `password` (convención del provider):
  ```php
  Auth::attempt(['correo' => $correo, 'password' => $contrasena], $recordarme);
  ```
- La contraseña se cifra con bcrypt mediante el cast `hashed` o `Hash::make()`.
- Sanctum (`config/sanctum.php`, guard `web`): `bootstrap/app.php` activa `statefulApi()`, así que un frontend del mismo dominio se autentica en `/api/*` con la cookie de sesión. `routes/api.php` contiene el grupo `auth:sanctum` donde irán los endpoints; de momento solo tiene `GET /api/usuario`.
- **Los tokens están desactivados en esta etapa**: `AppServiceProvider` ignora los Bearer tokens y no existe la tabla `personal_access_tokens`. Para habilitarlos más adelante:
  1. `php artisan vendor:publish --tag=sanctum-migrations && php artisan migrate`
  2. Agregar `use Laravel\Sanctum\HasApiTokens;` al modelo `Usuario`.
  3. Quitar `Sanctum::getAccessTokenFromRequestUsing(...)` de `AppServiceProvider`.

### Autorización: Spatie Laravel Permission

- `Usuario` usa el trait `HasRoles` (guard `web`). Los equipos de Spatie (*teams*) están desactivados: cada usuario pertenece a una sola liga y el contexto de liga se valida con `usuarios.liga_id`.
- Roles (`database/seeders/RolesYPermisosSeeder.php`):
  - `superadministrador`: todos los permisos y además `Gate::before`, que le concede cualquier verificación. Puede tener `liga_id = null`.
  - `administrador`: todos los permisos excepto `ligas.gestionar`.
  - `representante`: `equipos.ver`, `equipos.editar`, `jugadores.*`, `plantillas.gestionar`, `torneos.ver`.
- Permisos: `ligas.gestionar`, `usuarios.gestionar`, `equipos.{ver,crear,editar,eliminar}`, `representantes.gestionar`, `jugadores.{ver,crear,editar,eliminar}`, `plantillas.gestionar`, `torneos.{ver,crear,editar,eliminar}`, `inscripciones.gestionar`, `jornadas.gestionar`, `partidos.gestionar`, `resultados.registrar`, `estadisticas.gestionar`, `sanciones.gestionar`.
- **Contexto de liga**: `$usuario->perteneceALiga($liga)` devuelve `true` para el superadministrador y, para los demás, solo si es su liga (un usuario sin liga nunca pertenece). Las policies combinarán el permiso, la liga y, para los representantes, la pertenencia al equipo según `representantes_equipos`.
- Middleware registrado: `role`, `permission` y `role_or_permission`.
  ```php
  Route::middleware(['auth', 'permission:equipos.crear'])->post('/equipos', ...);
  Route::middleware(['auth', 'role:administrador|superadministrador'])->group(...);
  ```

### Comandos de roles y permisos

```bash
php artisan db:seed --class=RolesYPermisosSeeder        # crea o sincroniza roles y permisos (idempotente)
php artisan permission:create-role representante web
php artisan permission:create-permission "torneos.ver" web
php artisan permission:assign-role administrador 5 web "App\Models\Usuario"   # el modelo es obligatorio (por defecto busca App\Models\User)
php artisan permission:show                               # matriz de roles y permisos
php artisan permission:cache-reset
```

Desde código o tinker:

```php
$usuario->assignRole('representante');
$usuario->syncRoles(['administrador']);
$usuario->givePermissionTo('sanciones.gestionar');
Role::findByName('representante')->givePermissionTo('torneos.ver');
$usuario->can('jugadores.crear');
```

Crear un superadministrador:

```php
Usuario::create(['nombre' => 'Super', 'correo' => 'super@liga360.test', 'contrasena' => 'una-contraseña-segura'])
    ->assignRole('superadministrador');
```

## Generador de CRUD (ibex/crud-generator)

Ya se comprobó que funciona con las tablas en español. Para ello el proyecto incluye:

1. **Inflector en español** (`app/Support/InflectorEspanol.php`, registrado en `AppServiceProvider`). Así `jugadores → Jugador` y `sanciones → Sancion` (sin acento), y `Route::resource('jugadores')` genera el parámetro `{jugador}`. Con el inflector inglés el resultado sería `Jugadore`/`Sancione`.
2. **Layout `layouts.app` y componentes Blade** (`x-app-layout`, `x-input-label`, `x-text-input`, `x-input-error`, `x-primary-button`). Las vistas Tailwind de ibex los necesitan, y **sin ellos ibex instala `laravel/breeze` automáticamente**.
3. `config/crud.php` excluye `contrasena` y `token_recordar` de los formularios.

### Comando recomendado: `liga360:crud`

`make:crud` **sobrescribe el modelo**, y si respondes «n» tampoco genera el FormRequest. El envoltorio `liga360:crud` usa siempre el stack Tailwind, respalda el modelo y lo restaura al terminar. Además se niega a sobrescribir un controlador existente salvo que pases `--force`.

```bash
php artisan liga360:crud equipos
php artisan liga360:crud jugadores
php artisan liga360:crud torneos
php artisan liga360:crud jornadas
php artisan liga360:crud partidos
php artisan liga360:crud sanciones
# opciones: --route=nombre-ruta  --force
```

Cada comando genera `app/Http/Controllers/{Modelo}Controller.php`, `app/Http/Requests/{Modelo}Request.php` y `resources/views/{modelo}/{index,create,edit,form,show}.blade.php`. Después hay que registrar la ruta que muestra el comando, protegida con auth y permisos:

```php
Route::middleware('auth')->group(function () {
    Route::resource('jugadores', JugadorController::class)->middleware('permission:jugadores.ver');
});
```

Después de generar un CRUD, revisa el FormRequest (agrega `exists:`, `Rule::enum()` y la autorización por liga) y traduce los textos de las vistas.

### Comando original de ibex

```bash
php artisan make:crud {tabla} {bootstrap|tailwind|livewire|api} [--route=]
php artisan vendor:publish --tag=crud         # config (ya publicada)
php artisan vendor:publish --tag=stubs-crud   # stubs para personalizar
```

Usa siempre `tailwind` (o `api`). `bootstrap` instalaría `laravel/ui` + Bootstrap y `livewire` instalaría un starter kit.

## Organización del código

```
app/
├── Console/Commands/GenerarCrud.php   # liga360:crud
├── Enums/                             # estados, formato, posición, tipo de sanción
├── Models/                            # 13 modelos del dominio
├── Observers/                         # reglas de negocio (saving)
├── Support/InflectorEspanol.php
└── View/Components/AppLayout.php
database/
├── factories/                         # Liga, Usuario, Equipo, Jugador, Torneo
├── migrations/
└── seeders/                           # RolesYPermisos, Liga, UsuarioAdministrador
tests/Feature/                         # estructura, relaciones, reglas, autorización
```
