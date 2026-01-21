CREATE DATABASE IF NOT EXISTS restaurante_mesas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE restaurante_mesas;

CREATE TABLE usuario (
    usuario_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE mesa (
    mesa_id INT AUTO_INCREMENT PRIMARY KEY,
    numero INT NOT NULL,
    plazas INT NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE tramo_horario (
    tramo_horario_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE reserva (
    reserva_id INT AUTO_INCREMENT PRIMARY KEY,

    usuario_id INT NOT NULL,
    mesa_id INT NOT NULL,
    tramo_horario_id INT NOT NULL,
    fecha DATE NOT NULL,

    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_reserva_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuario(usuario_id) ON DELETE CASCADE,

    CONSTRAINT fk_reserva_mesa FOREIGN KEY (mesa_id)
        REFERENCES mesa(mesa_id) ON DELETE CASCADE,

    CONSTRAINT fk_reserva_tramo FOREIGN KEY (tramo_horario_id)
        REFERENCES tramo_horario(tramo_horario_id) ON DELETE CASCADE,

    UNIQUE KEY unique_reserva (mesa_id, fecha, tramo_horario_id)
);
