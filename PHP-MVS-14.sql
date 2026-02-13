Create database centro2;

use centro2;

DROP TABLE IF EXISTS alumnos;

CREATE TABLE alumnos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  email VARCHAR(120),
  edad INT NOT NULL,
  fecha_creacion DATETIME NOT NULL
);

ALTER TABLE alumnos MODIFY fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;