# Actividad 2 – Desarrollo Producto 1 (Cliente-Servidor)

## Objetivos
Implementar un sistema cliente-servidor funcional, con autenticación y persistencia de datos en una base de datos MySQL.

Este proyecto es un **demo de sistema de login y registro de usuarios** con HTML, CSS, JS y PHP.  
El objetivo principal es mostrar la funcionalidad y el estilo de la interfaz, incluyendo:

- Login y Registro en pestañas (tabs).  
- Validación básica de inputs.  
- Card estilizado con colores y bordes.  
- Panel de usuario (con fondo personalizable).  
- Carpeta `assets` para CSS y JS.

## Requisitos mínimos
- Cliente que envíe solicitudes a un servidor (fetch con JS).  
- Servidor que procese y devuelva respuestas en JSON (PHP).  
- Base de datos MySQL para persistencia simple.  
- Módulo de autenticación y registro de usuarios.

## Estructura del proyecto
CLIENTE-SERVIDOR/
├─ index.html # Página principal con login y registro
├─ readme.md # Documentación del proyecto
├─ db.php # Conexión a la base de datos
├─ cliente/
│ └─ panel.php # Panel de usuario
├─ api/ # Scripts PHP del servidor
│ ├─ check:session.php # Validación de sesión
│ ├─ db.php # Conexión a DB (requerido por scripts)
│ ├─ items.php # Gestión de items
│ ├─ login.php # Inicio de sesión
│ ├─ logout.php # Cierre de sesión
│ ├─ perfil.php # Perfil de usuario
│ └─ registro.php # Registro de usuarios
├─ assets/
│ ├─ css/
│ │ └─ style.css # Estilos
│ └─ js/
│ ├─ main.js # Funcionalidad general
│ ├─ funciones.js # Funciones auxiliares
│ └─ login.js # Funciones de login

## Requisitos para ejecutar
- Servidor local con PHP (XAMPP, WAMP, etc.)  
- MySQL
- Navegador moderno (Chrome, Edge, Firefox) 

## Funcionalidad de sistema

Login y Registro
- El usuario se registra o inicia sesión.
Datos enviados al servidor y guardados/verificados en la base de datos.
Contraseñas protegidas con hash.

- Panel de usuario
Acceso solo si la sesión está activa.
Permite agregar, listar y eliminar items.

- Base de datos
Guarda usuarios (users) y sus contraseñas encriptadas.
Guarda los items para persistencia.

- Comunicación cliente-ser-vidor
Cliente (HTML/JS) envía solicitudes con fetch.
Servidor (PHP) procesa y devuelve respuestas en JSON.

- Estilos y presentación
Bootstrap y CSS personalizado para tabs, cards y botones.
Fondo del panel y colores para mejorar la experiencia visual.

## Configuración de base de datos

Crear base de datos:

```sql
CREATE DATABASE actividad2;

- - crear tablas users:

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

- - crear tablas items:

CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    creado_por INT NOT NULL, -- ID del usuario que creó el item
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (creado_por) REFERENCES users(id) ON DELETE CASCADE
);