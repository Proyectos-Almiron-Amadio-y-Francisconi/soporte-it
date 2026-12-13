# Soporte IT

Plataforma web para publicar y solicitar servicios informáticos. Trabajo final de Portales y Comercio Electrónico.

**Integrantes:** Candela Francisconi Torres, Florencia Almirón y Franco Ezequiel Amadio

---

## 1. Descripción

Soporte IT conecta a técnicos que ofrecen servicios de reparación y soporte (hardware, software y redes) con personas que necesitan resolver un problema con sus equipos.

---

## 2. Usuarios y funciones

| Usuario | Qué puede hacer |
|---|---|
| Sin sesión | Ver los servicios, filtrarlos por categoría, registrarse e iniciar sesión. |
| Con sesión | Publicar servicios, editar y borrar los suyos, solicitar los de otros y ver sus solicitudes. |

No hay roles fijos: cualquier usuario registrado puede publicar y solicitar. En cada solicitud, quien publicó el servicio es el **prestador** y quien lo pidió es el **cliente**.

- El prestador acepta o rechaza las solicitudes que recibe.
- El cliente cancela las solicitudes que hizo.
- Nadie puede solicitar su propio servicio.

---

## 3. Funcionalidades

| Función | Ruta |
|---|---|
| Listado de servicios | `GET /servicios/todos` |
| Filtro por categoría | `POST /servicios/filtrar` |
| Formulario para publicar | `GET /servicios/agregar` |
| Guardar el servicio | `POST /servicios/creando` |
| Formulario para editar | `GET /servicios/editar/{id}` |
| Guardar los cambios | `POST /servicios/editando` |
| Borrar un servicio | `POST /servicios/borrar/{id}` |
| Formulario para solicitar | `GET /contrataciones/agregar/{id}` |
| Guardar la solicitud | `POST /contrataciones/creando` |
| Listado de solicitudes | `GET /contrataciones/todas` |
| Aceptar, rechazar o cancelar | `POST /contrataciones/cambiando` |
| Formulario de registro | `GET /usuarios/registro` |
| Guardar el usuario | `POST /usuarios/registrando` |
| Formulario de inicio de sesión | `GET /usuarios/login` |
| Iniciar sesión | `POST /usuarios/iniciando` |
| Cerrar sesión | `GET /usuarios/salir` |

Toda solicitud nueva queda en estado **pendiente**. Después puede pasar a **aceptada**, **rechazada** o **cancelada**. Si se borra un servicio, también se borran sus solicitudes.

Al registrarse, la contraseña (mínimo 6 caracteres) se guarda encriptada y el email no se puede repetir. Al iniciar sesión, el sistema guarda quién es el usuario en la sesión, y con eso decide qué botones mostrar y qué acciones permitir.

---

## 4. Modelo de datos

**TUsuarios**
| Columna | Tipo | Detalle |
|---|---|---|
| `_id` | entero | clave primaria |
| `_nombre` | texto | |
| `_email` | texto | no se repite |
| `_clave` | texto | contraseña encriptada |

**TCategorias**
| Columna | Tipo | Detalle |
|---|---|---|
| `_id` | entero | clave primaria |
| `_nombre` | texto | |
| `_descripcion` | texto | opcional |

**TServicios**
| Columna | Tipo | Detalle |
|---|---|---|
| `_id` | entero | clave primaria |
| `_idPrestador` | entero | clave foránea a `TUsuarios` (quien lo publicó) |
| `_idCategoria` | entero | clave foránea a `TCategorias` |
| `_titulo` | texto | |
| `_descripcion` | texto | opcional |
| `_precio` | decimal | |

**TContrataciones**
| Columna | Tipo | Detalle |
|---|---|---|
| `_id` | entero | clave primaria |
| `_idServicio` | entero | clave foránea a `TServicios` |
| `_idCliente` | entero | clave foránea a `TUsuarios` (quien lo pidió) |
| `_estado` | texto | `pendiente`, `aceptada`, `rechazada` o `cancelada` |
| `_mensaje` | texto | opcional |

**Relaciones**
- Un usuario publica muchos servicios.
- Una categoría tiene muchos servicios.
- Un servicio tiene muchas solicitudes.
- Un usuario hace muchas solicitudes.

---

## 5. Motor de base de datos

Usamos **SQLite** porque guarda todo en un solo archivo (`database/database.sqlite`), no hay que instalar ningún servidor y funciona con Laravel sin cambios.

---

## 6. Tecnologías

- PHP y Laravel
- Blade para las vistas
- SQLite como base de datos
- CSS

---

## 7. Estructura principal

```
app/Models/                 TUsuarios, TCategorias, TServicios, TContrataciones
app/Http/Controllers/       TUsuariosController, TServiciosController, TContratacionesController
database/migrations/        una migración por tabla
routes/web.php              todas las rutas
resources/views/            vistas de usuarios, servicios y solicitudes
resources/views/layouts/    sitio.blade.php (header y footer)
public/css/estilos.css      estilos del sitio
```

---

## 8. Cómo ejecutar el proyecto

1. Instalar las dependencias:
   ```
   composer install
   ```
2. Copiar la configuración y generar la clave:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
3. Crear las tablas (si pregunta por crear `database.sqlite`, responder que sí):
   ```
   php artisan migrate
   ```
4. Cargar las categorías (más abajo).
5. Prender el servidor:
   ```
   php artisan serve
   ```
6. Abrir `http://localhost:8000`.
7. Registrarse desde la página (menú **Registrarse**) e iniciar sesión.

**Categorías**

Se cargan con el gestor SQLite usado en clase, abriendo `database/database.sqlite`:

```sql
INSERT INTO TCategorias (_nombre, _descripcion) VALUES ('Hardware', 'Reparación y mantenimiento de equipos');
INSERT INTO TCategorias (_nombre, _descripcion) VALUES ('Software', 'Instalación y configuración de programas');
INSERT INTO TCategorias (_nombre, _descripcion) VALUES ('Redes', 'Internet, WiFi y cableado');
```

Los usuarios y los servicios se crean desde la propia página.

---

## 9. Mejoras futuras

Cosas que podríamos agregar a la web, pero que no incluimos para enfocarnos en lo que pide la consigna:

- Recuperar la contraseña si se olvida.
- Un administrador que gestione categorías y usuarios.
- Reseñas y mensajes entre cliente y prestador.