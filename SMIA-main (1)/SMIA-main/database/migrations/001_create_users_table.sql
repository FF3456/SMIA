-- ========================================
-- Tabla: users (HU-02, RF-01, RF-02, RF-03)
-- Descripción: Usuarios del sistema SMIA
-- Responsable: Cristhian Cepeda (DBA/Backend)
-- Fecha: 22/02/2026
-- ========================================

CREATE TABLE users (
    user_id SERIAL PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    role VARCHAR(50) NOT NULL DEFAULT 'ciudadano',
    unidad_tecnica VARCHAR(50),
    intentos_fallidos INTEGER DEFAULT 0,
    bloqueo_hasta TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Índices para rendimiento (RNF-02)
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_users_unidad_tecnica ON users(unidad_tecnica);

COMMENT ON TABLE users IS 'Usuarios del sistema SMIA - HU-02, RF-01 a RF-04';