CREATE TABLE citas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  codigo CHAR(8) NOT NULL UNIQUE,
  paciente_id INT UNSIGNED NOT NULL,
  doctor_id INT UNSIGNED NOT NULL,
  especialidad_id INT UNSIGNED NOT NULL,
  inicio DATETIME NOT NULL,
  fin DATETIME NOT NULL,
  estado ENUM('pendiente','confirmada','en_sala','atendida','cancelada','no_asistio') NOT NULL DEFAULT 'pendiente',
  turno SMALLINT UNSIGNED NULL,
  motivo VARCHAR(200) NOT NULL DEFAULT '',
  notas VARCHAR(300) NULL,
  canal ENUM('web','recepcion','telefono') NOT NULL DEFAULT 'web',
  creada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  hueco VARCHAR(40) GENERATED ALWAYS AS (IF(estado IN ('cancelada','no_asistio'), NULL, CONCAT(doctor_id, '|', inicio))) STORED,
  UNIQUE KEY uq_hueco (hueco),
  KEY idx_inicio (inicio),
  KEY idx_paciente (paciente_id, inicio),
  KEY idx_doctor (doctor_id, inicio),
  CONSTRAINT fk_cita_pac FOREIGN KEY (paciente_id) REFERENCES pacientes(id),
  CONSTRAINT fk_cita_doc FOREIGN KEY (doctor_id) REFERENCES doctores(id),
  CONSTRAINT fk_cita_esp FOREIGN KEY (especialidad_id) REFERENCES especialidades(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- fin
CREATE TABLE consultas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cita_id INT UNSIGNED NOT NULL UNIQUE,
  doctor_id INT UNSIGNED NOT NULL,
  paciente_id INT UNSIGNED NOT NULL,
  diagnostico VARCHAR(200) NOT NULL,
  indicaciones VARCHAR(400) NOT NULL DEFAULT '',
  creada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_con_cita FOREIGN KEY (cita_id) REFERENCES citas(id),
  KEY idx_con_pac (paciente_id, creada),
  KEY idx_con_doc (doctor_id, creada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- fin
CREATE TABLE recetas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  consulta_id INT UNSIGNED NOT NULL,
  medicamento VARCHAR(100) NOT NULL,
  dosis VARCHAR(60) NOT NULL,
  frecuencia VARCHAR(60) NOT NULL,
  dias SMALLINT UNSIGNED NOT NULL DEFAULT 5,
  CONSTRAINT fk_rec_con FOREIGN KEY (consulta_id) REFERENCES consultas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- fin
CREATE TABLE cobros (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cita_id INT UNSIGNED NOT NULL UNIQUE,
  paciente_id INT UNSIGNED NOT NULL,
  concepto VARCHAR(120) NOT NULL,
  monto DECIMAL(10,2) NOT NULL,
  metodo ENUM('efectivo','qr','tarjeta') NULL,
  estado ENUM('pendiente','pagado','anulado') NOT NULL DEFAULT 'pendiente',
  referencia VARCHAR(20) NULL,
  pagado_en DATETIME NULL,
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cob_cita FOREIGN KEY (cita_id) REFERENCES citas(id),
  KEY idx_cob_pac (paciente_id, creado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- fin
CREATE TABLE notificaciones (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT UNSIGNED NOT NULL,
  tipo VARCHAR(30) NOT NULL,
  titulo VARCHAR(120) NOT NULL,
  texto VARCHAR(255) NOT NULL,
  enlace VARCHAR(120) NULL,
  leida TINYINT(1) NOT NULL DEFAULT 0,
  creada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_not_usr FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  KEY idx_usr (usuario_id, leida, creada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
