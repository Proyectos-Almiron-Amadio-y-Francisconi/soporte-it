# Soporte IT

Plataforma web para publicar y solicitar servicios informáticos. Trabajo final de Portales y Comercio Electrónico.

**Integrantes:** Candela Francisconi Torres, Florencia Almirón y Franco Ezequiel Amadio

---

## 1. Descripción

Soporte IT conecta a técnicos que ofrecen servicios de reparación y soporte (hardware, software y redes) con personas que necesitan resolver un problema con sus equipos.

---

## 2. Tipos de usuarios y funciones

| Usuario | Qué puede hacer |
|---|---|
| Cliente | Ver los servicios, filtrarlos por categoría y solicitar uno. |
| Prestador | Publicar un servicio, editarlo y borrarlo. |

Los dos pueden ver el listado de solicitudes. No existe inicio de sesión: quien publica o solicita elige su usuario en el formulario.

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

Toda solicitud nueva queda en estado **pendiente**. Si se borra un servicio, también se borran sus solicitudes.

---

## 4. Modelo de datos

**TUsuarios**
| Columna | Tipo | Detalle |
|---|---|---|
| `_id` | entero | clave primaria |
| `_nombre` | texto | |
| `_email` | texto | opcional |
| `_rol` | texto | `prestador` o `cliente` |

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
| `_idPrestador` | entero | clave foránea a `TUsuarios` |
| `_idCategoria` | entero | clave foránea a `TCategorias` |
| `_titulo` | texto | |
| `_descripcion` | texto | opcional |
| `_precio` | decimal | |

**TContrataciones**
| Columna | Tipo | Detalle |
|---|---|---|
| `_id` | entero | clave primaria |
| `_idServicio` | entero | clave foránea a `TServicios` |
| `_idCliente` | entero | clave foránea a `TUsuarios` |
| `_estado` | texto | por defecto `pendiente` |
| `_mensaje` | texto | opcional |

**Relaciones**
- Un prestador publica muchos servicios.
- Una categoría tiene muchos servicios.
- Un servicio tiene muchas solicitudes.
- Un cliente hace muchas solicitudes.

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
app/Http/Controllers/       TServiciosController, TContratacionesController
database/migrations/        una migración por tabla
routes/web.php              todas las rutas
resources/views/            vistas de servicios y de solicitudes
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
4. Cargar los datos de ejemplo (más abajo).
5. Prender el servidor:
   ```
   php artisan serve
   ```
6. Abrir `http://localhost:8000`.

**Datos de ejemplo**

Se cargan con el gestor SQLite usado en clase, abriendo `database/database.sqlite`:

```sql
INSERT INTO TUsuarios (_nombre, _email, _rol) VALUES ('Franco Amadio', 'franco@ejemplo.com', 'prestador');
INSERT INTO TUsuarios (_nombre, _email, _rol) VALUES ('Florencia Almirón', 'florencia@ejemplo.com', 'prestador');
INSERT INTO TUsuarios (_nombre, _email, _rol) VALUES ('Candela Francisconi', 'candela@ejemplo.com', 'cliente');

INSERT INTO TCategorias (_nombre, _descripcion) VALUES ('Hardware', 'Reparación y mantenimiento de equipos');
INSERT INTO TCategorias (_nombre, _descripcion) VALUES ('Software', 'Instalación y configuración de programas');
INSERT INTO TCategorias (_nombre, _descripcion) VALUES ('Redes', 'Internet, WiFi y cableado');

INSERT INTO TServicios (_idPrestador, _idCategoria, _titulo, _descripcion, _precio) VALUES (1, 1, 'Cambio de pantalla de notebook', 'Reemplazo de pantalla dañada o rota', 45000);
INSERT INTO TServicios (_idPrestador, _idCategoria, _titulo, _descripcion, _precio) VALUES (2, 2, 'Formateo e instalación de Windows', 'Respaldo de archivos, instalación y programas básicos', 15000);
INSERT INTO TServicios (_idPrestador, _idCategoria, _titulo, _descripcion, _precio) VALUES (1, 1, 'Limpieza y cambio de pasta térmica', 'Limpieza interna de PC o notebook', 12000);
INSERT INTO TServicios (_idPrestador, _idCategoria, _titulo, _descripcion, _precio) VALUES (2, 3, 'Configuración de router y WiFi', 'Instalación y configuración de la red del hogar', 10000);
```

---

## 9. Mejoras futuras

Cosas que podríamos agregar a la web, pero que no incluimos para enfocarnos en lo que pide la consigna:

- Registro e inicio de sesión, con roles de cliente y prestador.
- Que cada prestador edite y borre solamente sus propios servicios.
- Crear usuarios nuevos desde la página.
- Que el prestador acepte o rechace las solicitudes.
- Un panel para que el prestador vea las solicitudes que recibió y el cliente el estado de las suyas.
- Reseñas y mensajes entre cliente y prestador.