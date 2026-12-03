# Gestor de Canchas

Aplicación web para administrar las canchas de fútbol, baloncesto y voleibol de un complejo deportivo, registrar las reservas de sus clientes y evitar conflictos de horarios.

**Estudiante:** Santiago Pantoja Muñoz

## Tecnologías

- Laravel 13 (PHP 8.3 o superior)
- MySQL / MariaDB (XAMPP)
- Blade y Laravel Breeze (autenticación)
- Tailwind CSS y Vite

## Funcionalidades

- **Autenticación:** registro de usuarios, inicio y cierre de sesión con Laravel Breeze. Los módulos de canchas y reservas solo son accesibles para usuarios autenticados (middleware `auth`).
- **Canchas:** CRUD completo (registrar, listar, editar y eliminar). No se puede eliminar una cancha que tenga reservas asociadas.
- **Reservas:** CRUD completo con selección de la cancha en una lista desplegable.

### Reglas de negocio (validadas en el servidor)

- Cada reserva dura una hora y debe comenzar en una hora exacta (14:00, 15:00...).
- Toda reserva nueva queda en estado **pendiente**; el estado se puede cambiar al editarla (pendiente, confirmada, cancelada).
- El valor se calcula automáticamente con el precio por hora de la cancha. No se ingresa manualmente y se actualiza en el formulario al cambiar de cancha.
- No se pueden crear reservas para canchas inactivas, ni cambiar una reserva a una cancha inactiva.
- No pueden existir dos reservas vigentes (pendiente o confirmada) para la misma cancha, fecha y hora. Las canceladas no ocupan el horario. Al editar, la reserva no se cuenta a sí misma como conflicto.

## Modelo de datos

- **canchas:** id, nombre, tipo (futbol, baloncesto, voleibol), precio_hora, estado (1 activa / 0 inactiva), timestamps.
- **reservas:** id, cancha_id (FK a canchas.id), cliente, telefono, fecha, hora, valor, estado (pendiente, confirmada, cancelada), timestamps.

Relación: una cancha tiene muchas reservas; cada reserva pertenece a una cancha.

## Requisitos

- PHP 8.3 o superior con las extensiones pdo_mysql, mbstring, openssl, fileinfo y zip
- Composer
- Node.js y npm
- MySQL o MariaDB (por ejemplo, el de XAMPP)

## Instalación y ejecución

1. Clonar el repositorio:
   ```bash
   git clone https://github.com/saantiagg/gestor-canchas.git
   cd gestor-canchas
   ```
2. Instalar las dependencias:
   ```bash
   composer install
   npm install
   ```
3. Crear el archivo de configuración y la clave de la aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   En Windows (PowerShell) se puede usar `copy .env.example .env`.
4. Crear en MySQL una base de datos llamada `gestor_canchas` (utf8mb4) y, si es necesario, ajustar `DB_USERNAME` y `DB_PASSWORD` en el `.env`.
5. Crear las tablas:
   ```bash
   php artisan migrate
   ```
6. Compilar los estilos e iniciar el servidor:
   ```bash
   npm run build
   php artisan serve
   ```
7. Abrir http://127.0.0.1:8000, registrar un usuario e ingresar a los módulos **Canchas** y **Reservas** desde el menú.

## Video demostrativo

Enlace: _(agregar aquí el enlace del video)_
