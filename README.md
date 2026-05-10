# Sistema de Gestion de Observaciones Academicas

Sistema web PHP + MySQL para registrar y consultar observaciones academicas
con tres tipos de usuario: Administrador, Instructor y Aprendiz.

---

## Requisitos

- XAMPP o WAMP con PHP 8.1+ y MySQL 5.7+
- Navegador moderno

---

## Instalacion paso a paso

### 1. Copiar el proyecto

Copia la carpeta `/proyecto` dentro de:
- XAMPP: `C:/xampp/htdocs/proyecto`
- WAMP:  `C:/wamp64/www/proyecto`

### 2. Crear la base de datos

1. Abre phpMyAdmin en `http://localhost/phpmyadmin`
2. Haz clic en "Nueva" base de datos o usa la pestaña SQL
3. Importa el archivo `database.sql` que esta en la raiz del proyecto
   (Menu Importar -> Seleccionar archivo -> `database.sql` -> Continuar)

La base de datos se llama `observaciones_academicas` y se crea automaticamente.

### 3. Configurar credenciales de la base de datos

Abre el archivo:
```
proyecto/config/database.php
```

Modifica estas 4 lineas segun tu entorno:
```php
define('DB_HOST',  'localhost');  // Casi siempre es localhost
define('DB_USER',  'root');       // Usuario de MySQL
define('DB_PASS',  '');           // Contrasena (en XAMPP por defecto esta vacia)
define('DB_NAME',  'observaciones_academicas');  // No cambiar
```

### 4. Acceder al sistema

Abre el navegador en:
```
http://localhost/proyecto/login.php
```

### 5. Credenciales iniciales del administrador

```
Correo:     admin@sena.edu.co
Contrasena: password
```

IMPORTANTE: Cambia la contrasena del administrador despues del primer ingreso.
Para generar un nuevo hash ejecuta en PHP:
```php
echo password_hash('TuNuevaContrasena', PASSWORD_DEFAULT);
```
Y actualiza el campo en la base de datos via phpMyAdmin.

---

## Estructura del proyecto

```
/proyecto
  /css
    estilos.css          Hoja de estilos principal
  /config
    database.php         Conexion PDO a MySQL (AQUI van las credenciales)
    session.php          Manejo de sesiones y control de acceso por rol
  /controllers
    AuthController.php   Login y logout
    AdminController.php  CRUD usuarios y fichas (solo ADMIN)
    InstructorController.php  CRUD observaciones (solo INSTRUCTOR)
  /models
    Usuario.php          Consultas sobre la tabla usuarios
    Ficha.php            Consultas sobre fichas e instructor_ficha
    Observacion.php      Consultas sobre observaciones
  /views
    navbar.php           Barra de navegacion compartida
    /admin
      panel.php          Panel del administrador
    /instructor
      panel.php          Panel del instructor
      observacion.php    Formulario para crear observaciones
    /aprendiz
      panel.php          Panel del aprendiz (solo lectura)
  index.php              Enrutador principal de acciones POST
  login.php              Pagina de inicio de sesion
  logout.php             Cierre de sesion
  database.sql           Script SQL para crear la base de datos
```

---

## Flujo de uso

1. El administrador crea fichas y usuarios (instructores y aprendices)
2. El administrador asigna aprendices a fichas y fichas a instructores
3. El instructor ingresa, ve sus fichas y crea observaciones sobre aprendices
4. El aprendiz ingresa y consulta sus propias observaciones

---

## Seguridad implementada

- Contrasenas con password_hash (bcrypt)
- Consultas preparadas PDO (prevencion de SQL Injection)
- Control de acceso por sesion y rol en cada vista
- Validacion de entradas en controladores
- htmlspecialchars en todas las salidas HTML
- session_regenerate_id al iniciar sesion

---

## Notas adicionales

- El proyecto usa rutas absolutas desde la raiz (/css/estilos.css).
  Si lo corres en una subcarpeta diferente a /proyecto ajusta las rutas en los HTML.
- PHP minimo requerido: 8.1 (por el uso de union types string|array).
  Para PHP 7.4 cambia `string|array $roles` por solo `$roles` en session.php.

##Activos del sistema
El proyecto cuenta con los siguientes activos:

- Base de datos MySQL compuesta de 4 tablas principales (Fichas, Instructor, Observaciones y Usuarios)
- Modulos y logica basada en PHP para controladores y modelos
- Interfaz grafica compuesta por HTML 5 y CSS
- Servidor XAMP con tomcat para la conexion en host local con el proyecto

## Deuda tecnica

Princiaples variables que generan deuda tecnica en el proyecto son:

Ausencia de variables de entorno para seguridad (No existe un archivo .env que almacene credenciales de conexion con BD o tokens).
No existen archivos para testeo automatico o rutas hardcodeadas en el proyecto, no existen funciones para edicion de registros, sin paginación
o recuperacion de contraseñas.

##Calidad y Seguridad

El sistema implementa funciones basicas como bcrypt, prepared statements, htmlspecialchars, RBAC entre otros,  pero carese de 
tokens CSRF para validar las peticiones de los metodos en el propio servidor, actualmente el entorno de desarollo es meramente local.

##Amenazas

Entre las posibles amenazas mas relevantes pueden ser:
- Acceso no autorizado por fuerza bruta
- Ataques CSRF y XSS ademas de la exposisión de las credenciales si el archivo de configuracion es accesible publicamente

##Vulnerabilidades

Principalmente el sistema contempla 3 vulnerabilidades de alta gravedad: No tiene CSRF, HTTPS y las credenciales estan en el mismo archivo PHP.
Con estas vulnerabilidades el sistema no es apto para ponerse en produccion.

##Riesgos

Entre los posibles riesgos los mas criticos pueden ser el robo de datos de los aprendices, ya que se involucran datos sensibles y podrian
traer implicaciones legales.

##Controles

* Preventivos: CSRF, HTTPS, rate limiting.
* Detectivos: Logs y alertas
* Correctivos: Backups, planes de recuperacion.

Pero el control de mayor impacto es agregar tokesn CSRF y mover las credenciales a variables de entorno en un archivo .env

