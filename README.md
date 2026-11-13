# Portales y Comercio Electrónico – TP Final

Plataforma web de publicación y contratación de servicios.

## Estado
En desarrollo

## Integrantes
- Florencia Almiron
- Franco Ezequiel Amadio
- Candela Francisconi Torres

## Materia
Portales y Comercio Electrónico – Prof. Carlos F. Gorosito

---

## Primera Semana: Propuesta y Planificación

### 1. Descripción del Proyecto
- **Temática:** Servicios informáticos.
- **Propósito:** Conectar prestadores de servicio de soporte técnico (técnicos, reparadores de hardware, administradores de redes) con usuarios particulares o pequeñas empresas que requieren asistencia técnica, mantenimiento o reparación de equipos.
- **Público destinatario:** 
  - *Prestadores:* Técnicos informáticos independientes que buscan ofrecer sus servicios, establecer tarifas y captar clientes.
  - *Clientes (Usuarios):* Personas o negocios que necesitan soluciones a problemas tecnológicos.

### 2. Funcionalidades Previstas
- **Gestión de Usuarios:** Registro y autenticación en la plataforma con roles diferenciados (Cliente y Prestador).
- **Gestión de Servicios (CRUD):** Los prestadores podrán crear, editar, eliminar y listar los servicios que ofrecen, incluyendo título, descripción, categoría y tarifa.
- **Búsqueda y Exploración:** Los clientes podrán visualizar un catálogo de servicios publicados y filtrarlos por categorías (ej. Hardware, Software, Redes).
- **Contratación de Servicios:** Un flujo donde el cliente envía una solicitud de contratación al prestador detallando su problema.
- **Seguimiento:** Un panel donde el prestador puede ver sus solicitudes recibidas y el cliente puede consultar el estado de las suyas.

### 3. Diseño de la Base de Datos
Se proponen las siguientes tablas principales para el modelo relacional:

- **Users (Usuarios):** 
  - *Campos principales:* `id`, `name`, `email`, `password`, `role` (cliente/prestador), `timestamps`.
- **Categories (Categorías):** 
  - *Campos principales:* `id`, `name`, `description`, `timestamps`.
- **Services (Servicios):**
  - *Campos principales:* `id`, `user_id` (FK), `category_id` (FK), `title`, `description`, `price`, `timestamps`.
  - *Relaciones:* Pertenece a un Usuario (prestador) y a una Categoría.
- **Service_Requests (Solicitudes de Contratación):**
  - *Campos principales:* `id`, `service_id` (FK), `client_id` (FK), `status` (pendiente, aceptada, rechazada), `message`, `timestamps`.
  - *Relaciones:* Pertenece a un Servicio y a un Usuario (cliente).

### 4. Tecnologías Elegidas
- **Lenguaje y Framework:** PHP con Laravel.
- **Motor de Base de Datos:** SQLite.
- **Justificación:** Se elige SQLite porque es un motor ligero que viene integrado y no requiere la configuración de un servidor de base de datos externo (como MySQL). Esto agiliza el desarrollo inicial, facilita compartir el repositorio Git entre los integrantes del grupo sin problemas de configuración, y permite ejecutar las migraciones de manera rápida y portable.

### 5. Primer Avance Técnico
Para esta primera semana, el avance técnico incluye:
- Inicialización del repositorio Git y estructura inicial del proyecto en Laravel.
- Configuración del entorno (`.env`) para la conexión con SQLite.
- Creación de las migraciones para las tablas `users`, `categories`, `services` y `service_requests`.
- Creación de los Modelos en Laravel y definición de sus relaciones principales utilizando programación orientada a objetos (Eloquent ORM).