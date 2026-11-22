-- CREATE DATABASE IF NOT EXISTS simtele_risk
-- CHARACTER SET utf8mb4
-- COLLATE utf8mb4_unicode_ci;

-- USE simtele_risk;

CREATE TABLE IF NOT EXISTS caso_estudio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(30) NOT NULL UNIQUE,
    nombre VARCHAR(120) NOT NULL,
    modelo_version VARCHAR(30) NOT NULL DEFAULT '2.0'
);

CREATE TABLE IF NOT EXISTS escenario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    caso_id INT NOT NULL,
    tipo ENUM('NORMAL', 'ESTRES', 'MAL_CONDICIONADO') NOT NULL,
    descripcion TEXT,
    parametros_json JSON NOT NULL,
    fuente_datos VARCHAR(255) NOT NULL DEFAULT 'Datos sintéticos educativos',
    UNIQUE KEY uq_caso_escenario (caso_id, tipo),
    CONSTRAINT fk_escenario_caso
        FOREIGN KEY (caso_id) REFERENCES caso_estudio(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS simulacion (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    escenario_id INT NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    usuario_equipo VARCHAR(100) DEFAULT 'Equipo de desarrollo',
    estado ENUM('COMPLETADA', 'ERROR') NOT NULL DEFAULT 'COMPLETADA',
    parametros_json JSON NOT NULL,
    entrada_json JSON NOT NULL,
    CONSTRAINT fk_simulacion_escenario
        FOREIGN KEY (escenario_id) REFERENCES escenario(id)
        ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS ejecucion_metodo (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    simulacion_id BIGINT NOT NULL,
    metodo VARCHAR(80) NOT NULL,
    tolerancia DOUBLE DEFAULT NULL,
    paso DOUBLE DEFAULT NULL,
    max_iter INT DEFAULT NULL,
    convergio TINYINT(1) DEFAULT NULL,
    tiempo_ms DOUBLE DEFAULT NULL,
    resultado_json JSON NOT NULL,
    CONSTRAINT fk_ejecucion_simulacion
        FOREIGN KEY (simulacion_id) REFERENCES simulacion(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS iteracion_resultado (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ejecucion_id BIGINT NOT NULL,
    numero INT NOT NULL,
    aproximacion_json JSON NOT NULL,
    residual DOUBLE DEFAULT NULL,
    error_abs DOUBLE DEFAULT NULL,
    error_rel DOUBLE DEFAULT NULL,
    CONSTRAINT fk_iteracion_ejecucion
        FOREIGN KEY (ejecucion_id) REFERENCES ejecucion_metodo(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS resultado_resumen (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    simulacion_id BIGINT NOT NULL UNIQUE,
    referencia_json JSON DEFAULT NULL,
    valor_json JSON NOT NULL,
    metrica_error_json JSON NOT NULL,
    interpretacion TEXT,
    CONSTRAINT fk_resumen_simulacion
        FOREIGN KEY (simulacion_id) REFERENCES simulacion(id)
        ON DELETE CASCADE
);

INSERT INTO caso_estudio (codigo, nombre) VALUES
('DETENCION', 'Detención de emergencia de cabinas'),
('DETERIORO', 'Deterioro mecánico y mantenimiento'),
('OSCILACIONES', 'Oscilaciones por viento'),
('SENSORES', 'Reconstrucción de señales de sensores')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO escenario (caso_id, tipo, descripcion, parametros_json)
SELECT id, 'NORMAL', 'Parámetros nominales de referencia', JSON_OBJECT()
FROM caso_estudio
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);

INSERT INTO escenario (caso_id, tipo, descripcion, parametros_json)
SELECT id, 'ESTRES', 'Condiciones más exigentes y perturbaciones mayores', JSON_OBJECT()
FROM caso_estudio
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);

INSERT INTO escenario (caso_id, tipo, descripcion, parametros_json)
SELECT id, 'MAL_CONDICIONADO', 'Subexperimento numéricamente sensible; no representa necesariamente peligro físico', JSON_OBJECT()
FROM caso_estudio
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);