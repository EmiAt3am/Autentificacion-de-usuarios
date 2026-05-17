✺ Sistema de Autenticación de Usuarios ✺


Descripción breve del sistema:

Este es un pequeño sistema web de autenticación desarrollado con PHP y MySQL. 
Permite a los usuarios registrarse, iniciar sesión de forma segura y acceder a una zona privada de perfil. 
El sistema incluye medidas de seguridad como el hashing de contraseñas usando password_hash y la
validación estricta de datos en el servidor, que protege contra accesos no autorizados e inyecciones 
SQL mediante el uso de sentencias preparadas.

Características principales:
𖤐 Registro de usuarios con validación de correos únicos.
𖤐 Inicio de sesión seguro con password_verify.
𖤐 Zona privada de perfil protegida por variables de sesión.
𖤐 Actualización de datos del perfil para nombre y correo.
𖤐 Cambio seguro de contraseña verificando la clave actual.
𖤐 Cierre de sesión.

─── ⋆⋅☆⋅⋆ ──

Requisitos del sistema:

Servidor Local:  XAMPP.
Lenguaje:  PHP 
Base de Datos: MySQL o MariaDB (gestionado vía phpMyAdmin).
Navegador Web:  Cualquier navegador moderno como Chrome, Firefox, Edge.

─── ⋆⋅☆⋅⋆ ──

Pasos para instalar y probar localmente

Paso 1: 

1. Descargue los archivos en formato ZIP.
2. Mueva la carpeta del proyecto dentro del directorio htdocs de su instalación de XAMPP.

Paso 2: 

1. Abra el Panel de Control de XAMPP e inicie los módulos Apache** y MySQL.
2. Abra su navegador y diríjase a http://localhost/phpmyadmin/.
3. Cree una nueva base de datos vacía llamada exactamente -> usuariosauth <-
4. Seleccione la base de datos recién creada y vaya a la pestaña >>>Importar<<<.
5. Seleccione el archivo usuariosauth.sql que se encuentra en la carpeta principal de este proyecto y haga clic en >>Importar<<. Esto creará la tabla 
>>usuarios<< con la estructura necesaria.

Paso 3:

El archivo de conexión va a asumir un entorno XAMPP por defecto:
* Servidor: `127.0.0.1`
* Usuario: `root`
* Contraseña: `""` 
* Puerto: `3307` (Nota: Si tu MySQL usa el puerto por defecto 3306, por favor edite el archivo `config/conexion.php` y cambie la variable `$puerto = 3306;`).

Paso 4: 

1. En su navegador web, ingrese a la siguiente ruta: `http://localhost/Mi_Proyecto_Auth/login.html`
2. Podrá registrar un usuario nuevo y probar todas las funcionalidades del sistema.


Gracias!!

─── ⋆⋅☆⋅⋆ ──