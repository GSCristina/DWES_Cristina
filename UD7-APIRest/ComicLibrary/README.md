# ComicLibrary · UD7

Alumno: Cristina Civico Ariza

Repositorio: https://github.com/GSCristina/DWES_Cristina.git

## Instalación

Laravel 13, SQLite, composer install, copiar .env.example a .env, php artisan key:generate, crear database/database.sqlite si no existe, php artisan migrate --seed, configurar LAB_API_KEY y php artisan serve.

Base: http://127.0.0.1:8000/api/v1. Accept: application/json; Content-Type: application/json para JSON.

## 1. Instalación y versionado

¿Qué comando habilita las rutas API y prepara Sanctum?

Respuesta: php artisan install:api

Estado: Correcta

He creado un proyecto Laravel y he ejecutado php artisan install:api, esto habilita el archivo routes/api.php y prepara Sanctum. Después he definido un grupo de rutas con prefijo v1 y una ruta GET /ping que devuelve u array php, Laravel lo convierte automáticamente en JSON. Funciona porque las rutas de api.php reciben el prefijo /api automáticamente, por lo que la URL final es /api/v1/ping. Las migraciones se han ejecutado correctamente.

### E1-1 · Terminal: php artisan --version y php artisan route:list --path=api

php artisan --version devuelve Laravel Framework 13.45.0. 
route:list --path=api muestra 1 ruta: GET|HEAD api/v1/ping definida en routes/api.php:4, por lo que el soporte API está instalado y el prefijo v1 funciona.

![Evidencia 1-1](evidencias/evidencia-1-1.png)

### E1-2 · GET /ping | No Auth | sin body | 200 {"status":"online"}

GET http://127.0.0.1:8000/api/v1/ping sin autenticación y sin body devuelve 200 OK con {"status":"online"}. El servidor responde correctamente.

![Evidencia 1-2](evidencias/evidencia-1-2.png)

## 2. Modelo y migración

¿Qué propiedad controla los campos asignables masivamente?

Respuesta: $fillable

Estado: Correcta

He generado el modelo Comic con migración, factory y seeder (make:model -mfs). La migración crea la tabla comics. n el modelo, $fillable define los campos asignables masivamente (protege frente a mass assignment) y $hidden oculta created_at y updated_at al serializar. Funciona porque Eloquent asocia el modelo Comic con la tabla comics y migrate crea esa tabla en SQLite.

### E2-1 · Terminal: migración comics marcada como Ran

php artisan migrate ejecuta la migración create_comics_table y migrate:status la muestra como [Ran], por lo que la tabla comics existe en SQLite.

![Evidencia 2-1](evidencias/evidencia-2-1.png)

### E2-2 · Tinker: App\Models\Comic::count() devuelve 0 en una base nueva

En Tinker, App\Models\Comic::count() devuelve 0 porque la base de datos es nueva y todavía no tiene cómics.

![Evidencia 2-2](evidencias/evidencia-2-2.png)

## 3. Factory y Seeder

¿Qué instrucción persiste diez registros generados?

Respuesta: Comic::factory()->count(10)->create()

Estado: Correcta

He completado ComicFactory con datos ficticios (faker) y ComicSeeder, que crea un cómic conocido con valores fijos y nueve cómics aleatorios con factory()->count(9)->create(). DatabaseSeeder llama a ComicSeeder, por lo que db:seed inserta 10 registros. Funciona porque create() persiste los modelos en la base de datos, a diferencia de make(), que solo los instancia en memoria. El seeder se ejecuta una sola vez para no duplicar registros.

### E3-1 · Terminal: seeder ejecutado y count() = 10

php artisan db:seed ejecuta ComicSeeder y Comic::count() devuelve 10: un cómic conocido (Astérix el galo) y nueve generados con la factory.

![Evidencia 3-1](evidencias/evidencia-3-1.png)

### E3-2 · Tinker: primer cómic con título Astérix el galo

Comic::first() devuelve el cómic con id 1, título "Astérix el galo", autor René Goscinny, editorial Dargaud, año 1961 y stock 5.

![Evidencia 3-2](evidencias/evidencia-3-2.png)

## 4. Consultas públicas

¿Qué respuesta corresponde a un identificador inexistente?

Respuesta: 404

Estado: Correcta

He creado el controlador API ComicController con los métodos index y show y he registrado las rutas de lectura con Route::apiResource(...)->only(['index','show']) dentro del grupo v1. Son rutas públicas, sin token. Funciona porque Laravel resuelve Comic $comic por route model binding: si el id existe devuelve el modelo y, si no, lanza ModelNotFoundException, que se convierte automáticamente en una respuesta 404.

### E4-1 · GET /comics | No Auth | sin body | 200 array de 10 cómics

GET /comics sin autenticación y sin body devuelve 200 OK con un array JSON de 10 cómics.

![Evidencia 4-1](evidencias/evidencia-4-1.png)

### E4-2 · GET /comics/1 (ajusta ID) | No Auth | 200 objeto JSON

GET /comics/1 sin autenticación devuelve 200 OK con el objeto JSON del cómic con id 1 (Astérix el galo).

![Evidencia 4-2](evidencias/evidencia-4-2.png)

### E4-3 · GET /comics/999999 | No Auth | 404

GET /comics/999999 devuelve 404 Not Found porque no existe ningún cómic con ese id.

![Evidencia 4-3](evidencias/evidencia-4-3.png)

## 5. Validación y API Resources

¿Qué método devuelve únicamente los datos validados?

Respuesta: $request->validated()

Estado: Correcta

He creado ComicResource, que define la salida de la API (id, title, author, publisher, year, stock y available calculado a partir del stock). También he creado StoreComicRequest y UpdateComicRequest con las reglas de validación, que se usarán en el CRUD del bloque 8. En el controlador, index devuelve ComicResource::collection y show un ComicResource. Funciona porque el Resource transforma el modelo en el JSON que quiero exponer, desacoplando la respuesta de la estructura de la base de datos.

### E5-1 · GET /comics | No Auth | 200 {"data":[…]} con available booleano

GET /comics sin autenticación devuelve 200 OK con {"data":[...]}: el array va envuelto en "data" y cada cómic incluye el campo booleano "available" (true si stock > 0).

![Evidencia 5-1](evidencias/evidencia-5-1.png)

### E5-2 · GET /comics/1 | No Auth | 200 {"data":{"id":1,…}} sin timestamps

GET /comics/1 devuelve 200 OK con {"data":{"id":1,...}} y sin created_at ni updated_at, porque el Resource solo expone los campos definidos en toArray.

![Evidencia 5-2](evidencias/evidencia-5-2.png)

## 6. Middleware y rate limiting

¿Qué ocurre si un middleware devuelve una respuesta sin llamar a $next?

Respuesta: Se interrumpe la cadena posterior

Estado: Correcta

He creado dos middleware. AuditApi registra método y ruta en el log y añade la cabecera X-Lab-App a la respuesta; está añadido al grupo api en bootstrap/app.php, por lo que se aplica a todas las rutas de la API. CheckClient comprueba la cabecera X-Lab-Client y, si no vale "classroom", devuelve 400 sin llamar a $next, interrumpiendo la cadena (no es autenticación, solo un filtro técnico). Además he aplicado throttle:3,1 a /limited para limitar a 3 peticiones por minuto, y la cuarta recibe 429.

### E6-1 · GET /client/status | No Auth | sin X-Lab-Client | 400

GET /client/status sin la cabecera X-Lab-Client devuelve 400 Bad Request con {"message":"Client header required"}.

![Evidencia 6-1](evidencias/evidencia-6-1.png)

### E6-2 · GET /client/status | X-Lab-Client: classroom | 200 y X-Lab-App en respuesta

GET /client/status con X-Lab-Client: classroom devuelve 200 OK con {"ok":true} y la cabecera de respuesta X-Lab-App: ComicLibrary añadida por AuditApi.

![Evidencia 6-2](evidencias/evidencia-6-2.png)

### E6-3 · GET /limited cuatro veces en menos de un minuto | cuarta 429

Las tres primeras peticiones a GET /limited devuelven 200 y la cuarta dentro del mismo minuto devuelve 429 Too Many Requests, porque throttle:3,1 permite 3 peticiones por minuto.

![Evidencia 6-3](evidencias/evidencia-6-3.png)

### E6-4 · Terminal/editor: storage/logs/laravel.log con método y ruta (sin secretos)

storage/logs/laravel.log contiene entradas "ComicLibrary request" con el método (GET) y la ruta (api/v1/...) de las peticiones realizadas, sin datos sensibles.

![Evidencia 6-4](evidencias/evidencia-6-4.png)

## 7. Registro, Auth y Sanctum

¿Qué aporta HasApiTokens al modelo User?

Respuesta: Permite emitir y gestionar tokens personales

Estado: Correcta

He añadido el trait HasApiTokens al modelo User para poder emitir tokens personales de Sanctum. El registro valida los datos con RegisterRequest, cifra la contraseña con Hash::make y no emite token. El login valida con LoginRequest, comprueba las credenciales con Auth::guard('web')->once() y crea un token con la ability comics:write que caduca en una hora. La ruta /user está protegida con auth:sanctum, que exige el token en la cabecera Authorization: Bearer. También he implementado HTTP Basic con onceBasic como comparación didáctica. Las rutas de autenticación llevan throttle para limitar los intentos.

### E7-1 · POST /auth/register | No Auth | {"name":"Ana Demo","email":"ana@example.test","password":"Demo1234!","password_confirmation":"Demo1234!"} | 201; repetir: 422

POST /auth/register con credenciales ficticias devuelve 201 Created con id, name y email del usuario (sin contraseña ni token). Al repetir la misma petición devuelve 422 porque el email ya existe (unique:users,email).

![Evidencia 7-1](evidencias/evidencia-7-1.png)

### E7-2 · POST /auth/credentials | No Auth | {"email":"ana@example.test","password":"Demo1234!"} | 200 sin token

POST /auth/credentials con email y contraseña correctos devuelve 200 OK con los datos del usuario (id, name, email) y sin token: solo valida las credenciales.

![Evidencia 7-2](evidencias/evidencia-7-2.png)

### E7-3 · GET /basic/profile | Basic Auth: ana@example.test / Demo1234! | 200; sin auth 401

GET /basic/profile con HTTP Basic (ana@example.test / Demo1234!) devuelve 200 OK con los datos del usuario. Sin cabecera Authorization devuelve 401 Unauthorized. Basic es solo una comparación didáctica.

![Evidencia 7-3](evidencias/evidencia-7-3.png)

### E7-4 · POST /auth/login | No Auth | {"email":"ana@example.test","password":"Demo1234!"} | 200 token (ocultar)

POST /auth/login con credenciales correctas devuelve 200 OK con un token Bearer (token_type "Bearer") válido durante una hora y con la ability comics:write. El token está oculto en la captura.

![Evidencia 7-4](evidencias/evidencia-7-4.png)

### E7-5 · POST /auth/login | No Auth | {"email":"ana@example.test","password":"incorrecta"} | 401

POST /auth/login con contraseña incorrecta devuelve 401 Unauthorized con {"message":"Invalid credentials"} y no se emite ningún token.

![Evidencia 7-5](evidencias/evidencia-7-5.png)

### E7-6 · GET /user | Bearer token real | 200; sin token 401

GET /user con el token Bearer devuelve 200 OK con los datos del usuario autenticado. Sin token devuelve 401 Unauthorized, porque la ruta está protegida con auth:sanctum.

![Evidencia 7-6](evidencias/evidencia-7-6.png)

## 8. CRUD protegido

¿Qué verbo se utiliza para modificar parcialmente un cómic?

Respuesta: PATCH

Estado: Correcta

He añadido store, update y destroy al controlador usando StoreComicRequest y UpdateComicRequest, de modo que solo se guardan datos validados ($request->validated()). Las rutas de escritura están agrupadas bajo auth:sanctum, mientras que las de lectura siguen siendo públicas. store devuelve 201, update devuelve el recurso actualizado (PUT exige todos los campos y PATCH acepta cambios parciales) y destroy devuelve 204. Funciona porque Sanctum rechaza con 401 las peticiones sin token válido y la validación devuelve 422 con los errores por campo.

### E8-1 · POST /comics | No Auth | {"title":"Watchmen","author":"Alan Moore","publisher":"DC","year":1986,"stock":3} | 401

POST /comics sin token devuelve 401 Unauthorized: la escritura está protegida con auth:sanctum.

![Evidencia 8-1](evidencias/evidencia-8-1.png)

### E8-2 · POST /comics | Bearer | mismo JSON anterior | 201 data con ID (guárdalo)

POST /comics con token Bearer y datos válidos devuelve 201 Created con {"data":{...}} y el id del nuevo cómic (Watchmen).

![Evidencia 8-2](evidencias/evidencia-8-2.png)

### E8-3 · POST /comics | Bearer | {"title":"X","stock":-1} | 422 errors

POST /comics con {"title":"X","stock":-1} devuelve 422 Unprocessable Content con errors: faltan author, publisher y year, y stock debe ser como mínimo 0.

![Evidencia 8-3](evidencias/evidencia-8-3.png)

### E8-4 · PUT /comics/ID | Bearer | {"title":"Watchmen","author":"Alan Moore","publisher":"DC","year":1986,"stock":8} | 200

PUT /comics/ID con todos los campos devuelve 200 OK con el cómic actualizado (stock 8).

![Evidencia 8-4](evidencias/evidencia-8-4.png)

### E8-5 · PATCH /comics/ID | Bearer | {"stock":2} | 200 stock 2

PATCH /comics/ID con {"stock":2} devuelve 200 OK y solo cambia el stock a 2; el resto de campos se mantiene, porque en PATCH las reglas son "sometimes".

![Evidencia 8-5](evidencias/evidencia-8-5.png)

### E8-6 · DELETE /comics/ID | Bearer | sin body | 204 vacío

DELETE /comics/ID con token devuelve 204 No Content con el cuerpo vacío: el cómic se ha eliminado.

![Evidencia 8-6](evidencias/evidencia-8-6.png)

### E8-7 · GET /comics/ID | No Auth | 404 tras borrar

GET /comics/ID sin autenticación devuelve 404 Not Found, confirmando que el cómic ya no existe.

![Evidencia 8-7](evidencias/evidencia-8-7.png)

## 9. Abilities, API key y logout

¿Qué código indica que un token válido carece del permiso requerido?

Respuesta: 403

Estado: Correcta

He registrado el alias abilities (CheckAbilities de Sanctum) y he exigido comics:write en las rutas de escritura: un token sin esa ability recibe 403. La ruta /reports requiere reports:read, que el token del login no tiene, por lo que devuelve 403. También he creado el middleware CheckApiKey, que compara la cabecera X-API-Key con la clave guardada en .env (config/lab.php) usando hash_equals, y devuelve 401 si no coincide; la clave no se sube al repositorio. Por último, logout elimina el token actual y logoutAll elimina todos los tokens del usuario. Funciona porque Sanctum guarda los tokens en personal_access_tokens y deja de aceptarlos al borrarlos.

### E9-1 · GET /reports | Bearer válido | 403

GET /reports con un token válido emitido en el login (solo tiene la ability comics:write) devuelve 403 Forbidden: el token está autenticado pero no tiene el permiso reports:read.

![Evidencia 9-1](evidencias/evidencia-9-1.png)

### E9-2 · GET /integration/status | No Auth, X-API-Key real (ocultar) | 200; clave incorrecta 401

GET /integration/status con la cabecera X-API-Key correcta (oculta en la captura) devuelve 200 OK con {"status":"online"}. Con una clave incorrecta devuelve 401 con {"message":"Invalid API key"}.

![Evidencia 9-2](evidencias/evidencia-9-2.png)

### E9-3 · DELETE /auth/logout | Bearer | 200 mensaje de revocación

DELETE /auth/logout con el token Bearer devuelve 200 OK con el mensaje "Token revocado. Inicia sesión para generar otro." y elimina el token actual.

![Evidencia 9-3](evidencias/evidencia-9-3.png)

### E9-4 · GET /user | Bearer revocado | 401

GET /user con el token que acabo de revocar devuelve 401 Unauthorized: el token ya no existe en la base de datos.

![Evidencia 9-4](evidencias/evidencia-9-4.png)

### E9-5 · Genera dos tokens con login; DELETE /auth/logout-all con uno | 200; GET /user con cada token | ambos 401

Tras generar dos tokens con login, DELETE /auth/logout-all con uno de ellos devuelve 200 OK y revoca todos los tokens del usuario. GET /user con cada uno de los dos tokens devuelve 401.

![Evidencia 9-5](evidencias/evidencia-9-5.png)

## 10. Testing y documentación

¿Qué trait permite aislar los datos entre pruebas Feature?

Respuesta: RefreshDatabase

Estado: Correcta

He escrito tests Feature con PHPUnit que extienden Tests\TestCase y usan RefreshDatabase, de modo que cada test parte de una base de datos limpia y crea sus propios datos con factories. phpunit.xml fuerza SQLite en memoria (:memory:) para no tocar el catálogo real. Los tests cubren listado público, detalle, 404, acceso sin token (401), validación (422), CRUD completo con Sanctum::actingAs, token sin ability (403) y revocación real de un token tras logout. He añadido un test propio que comprueba que available es false cuando el stock es 0. Funciona porque cada petición pasa por el mismo pipeline de rutas y middleware que en producción.

### E10-1 · Terminal: 8 tests de ComicApiTest superados (más el test propio)

php artisan test --filter=ComicApiTest ejecuta los 8 tests del enunciado más mi test propio (available false con stock 0): 9 tests superados con RefreshDatabase y SQLite en memoria.

![Evidencia 10-1](evidencias/evidencia-10-1.png)

### E10-2 · Terminal: evidencia de un fallo provocado cambiando temporalmente una aserción, y posterior corrección

Cambié temporalmente la aserción de test_detail de assertOk() a assertNotFound(); el test falló (se esperaba 404 y se recibió 200). Tras restaurar assertOk(), el test volvió a pasar.

![Evidencia 10-2](evidencias/evidencia-10-2.png)

### E10-3 · Terminal: route:list -v --path=api y catálogo real intacto después de los tests

route:list -v --path=api muestra todas las rutas de la API con sus middleware (auth:sanctum, abilities, throttle...). Después de ejecutar los tests, Comic::count() sigue devolviendo 10: el catálogo real no se ha alterado porque los tests usan SQLite en memoria.

![Evidencia 10-3](evidencias/evidencia-10-3.png)

## Conclusiones

Logros: he creado el proyecto ComicLibrary con Laravel 13 (versión 13.45.0), he habilitado el soporte API con php artisan install:api, he configurado SQLite como base de datos y he definido la primera ruta versionada (GET /api/v1/ping), que responde 200 con {"status":"online"}. He comprobado el registro de la ruta con php artisan route:list --path=api y he realizado un commit por bloque, tal y como pide el enunciado.

## Reflexión técnica

Ventajas de la API REST: separa el backend del frontend, de modo que el mismo servicio puede ser consumido por una web, una app móvil u otros sistemas sin duplicar la lógica. Permite versionar (/api/v1) para evolucionar sin romper a los clientes existentes, y con recursos JSON, validación y códigos de estado HTTP (200, 201, 401, 403, 404, 422) las respuestas son coherentes y predecibles. Además, centraliza la validación y la seguridad en un único punto.
Diferencia: la autenticación responde a "¿quién eres?" y ocurre primero; la autorización responde a "¿qué puedes hacer?" y ocurre después. En la API, la lectura del catálogo es pública y la escritura exige estar autenticado mediante el middleware auth:sanctum.