# Aplicación de Gestión de Tareas

## Descripción

Este proyecto es una aplicación web para la gestión de tareas, desarrollada como parte de una prueba técnica.
Permite crear, listar, editar y eliminar tareas mediante una interfaz web y también expone un API REST.

La aplicación está construida con Laravel, utiliza MySQL como base de datos y sigue buenas prácticas de organización separando controladores web y API.

---

##  Tecnologías utilizadas

###  Backend
- PHP 8.1+ 
- Laravel 10
- MySQL
- Eloquent ORM 
- Blade (motor de plantillas)
- Bootstrap 5

---

##  Instalación y configuración del proyecto

###  Clonar el repositorio
abrir git bash
ejecutar este comando git clone https://github.com/bryanPachec/todo_list.git
cd todo_list

###  Instalar dependencias
Abre el terminal de comandos y ejecuta el siguiente comando
composer install

###  Configurar variables de entorno
Crea un archivo .env en la carpeta backend con el siguiente contenido:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_list
DB_USERNAME=root
DB_PASSWORD=


Es importante que la base de datos **todo_list** exista previamente en MySQL.
con el siguiente comando

CREATE DATABASE todo_list;

## Generar la clave de la aplicación
Ejecuta el siguiente comando
php artisan key:generate

## Ejecutar migraciones
Ejecuta el siguiente comando
php artisan migrate

Esto creará las tablas necesarias para el funcionamiento del sistema.

## Ejecutar el proyecto localmente
Ejecuta el siguiente comando
php artisan serve


La aplicación estará disponible en:
http://127.0.0.1:8000


## Funcionalidades principales

- Crear tareas
- Editar tareas
- Eliminar tareas
- Listar tareas
- Manejo de estados (pendiente, en proceso, completada)
- API REST para integración externa

## Autor

Desarrollado por **Brayan Pacheco Montoya**  
[GitHub](https://github.com/bryanPachec)


