CREATE DATABASE comentario;
USE comentario;

CREATE TABLE opiniones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100),
  correo VARCHAR(100),
  calificacion INT,
  comentarios TEXT
);
