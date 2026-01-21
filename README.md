# Sistema de Reservas de un Restaurante (MVC en PHP)

Aplicación desarrollada siguiendo los requisitos del ejercicio UF1844.

## Arquitectura

- **Core/**
  - `Router.php` — Enrutamiento por convención (`/controlador/método`)
  - `Controller.php` — Controlador base
  - `Auth.php` — Gestión de sesión y autenticación

- **App/Controllers/**
  - `HomeController` — Landing pública y dashboard del usuario
  - `AuthController` — Login, registro y logout
  - `ReservasController` — Flujo principal de reservas (index, create, store, delete)
  - `MesasController` — Listado simple de mesas (No necesario, simplemente visualizar)
  - `HorariosController` — Listado simple de tramos horarios (No necesario, simplemente visualizar)

- **App/Models/**
  - `Usuario`, `Mesa`, `TramoHorario`, `Reserva` — Modelos Eloquent con relaciones

- **views/**
  - `home/` — Landing entrada
  - `auth/` — Login y registro
  - `reservas/` — Crear y listar reservas
  - `mesas/` — Listado de mesas
  - `horarios/` — Listado de horarios

## Flujo del usuario

1. Acceso a la landing (`HomeController`)
2. Login o registro (`AuthController`)
3. Dashboard con:
   - **Nueva reserva**
   - **Mis reservas**
4. Formulario de reserva (`ReservasController@create`)
5. Validación y guardado (`ReservasController@store`)
6. Listado de reservas del usuario (`ReservasController@index`)

## Requisitos del ejercicio cubiertos

- ✔ MVC implementado manualmente  
- ✔ POO aplicada en controladores, modelos y núcleo  
- ✔ Uso de Eloquent como ORM  
- ✔ Autenticación básica (login, registro, logout)  
- ✔ Listado de mesas  
- ✔ Listado de tramos horarios  
- ✔ Creación de reservas con validación de disponibilidad  
- ✔ Listado de reservas del usuario  
- ✔ Vistas separadas y uso de Fomantic‑UI  

## Seed de datos (para pruebas)

Incluye:

- Mesas
- Tramos horarios
- Reserva de ejemplo para `usuario_id = 1` se encuentran en 'sql/sql-mini-seed.sql'.
