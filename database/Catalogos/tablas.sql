CREATE SCHEMA catalogos;
---------------------------------------------
-----TABLAS DEL ESQUEMA DE CATALOGOS---------
---------------------------------------------
--Tabla: Localidades - PENDIENTE
CREATE TABLE catalogos.estados(
    id_estado BIGSERIAL PRIMARY KEY,
    nombre_estado VARCHAR(150) NOT NULL,
    clave_estado VARCHAR(10),
    fecha_registro TIMESTAMP DEFAULT NOW(),
    fecha_actualizacion TIMESTAMP DEFAULT NULL,
    activo BOOLEAN NOT NULL DEFAULT TRUE
);
--Tabla: Localidades - PENDIENTE
CREATE TABLE catalogos.localidades(
	id_localidad BIGSERIAL PRIMARY KEY,
	id_estado int NOT NULL,
	nombre_estado VARCHAR(150) NOT NULL,
	codigo_postal VARCHAR(10) NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);

--Tabla: Genero ✅
CREATE TABLE catalogos.generos(
	id_genero BIGSERIAL PRIMARY KEY,
	nombre_genero VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
--INSERT INTO catalogos.generos(nombre_genero)VALUES('Masculino'),('Femenino')
--Tabla: Estados Civiles
CREATE TABLE catalogos.estados_civiles(
	id_estado_civil BIGSERIAL PRIMARY KEY,
	nombre_estado_civil VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
--Tabla: Escolaridades
CREATE TABLE catalogos.escolaridades(
	id_escolaridad BIGSERIAL PRIMARY KEY,
	nombre_escolaridad VARCHAR(150) NOT NULL,
	descripcion TEXT NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
--Tabla: Tiempo de Labor del Ultimo Trabajo
CREATE TABLE catalogos.tiempos_ultimo_trabajo(
	id_tiempo_ultimo_trabajo BIGSERIAL PRIMARY KEY,
	nombre_tiempo_ultimo_trabajo VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
--Tabla: Estatus de Documentos
CREATE TABLE catalogos.documentos(
	id_documento BIGSERIAL PRIMARY KEY,
	nombre_documentos VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
--Tabla: Condicionantes
CREATE TABLE catalogos.condicionantes(
	id_condicionante BIGSERIAL PRIMARY KEY,
	nombre_condicionante VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	orden INT DEFAULT 0,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
--Tabla: Estatus de Cita
CREATE TABLE catalogos.estatus_citas(
	id_estatus_cita BIGSERIAL PRIMARY KEY,
	nombre_estatus_cita VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	orden INT DEFAULT 0,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
--Tabla: Etapas Finales
CREATE TABLE catalogos.etapas_finales(
	id_etapa_final BIGSERIAL PRIMARY KEY,
	nombre_etapa_final VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	orden INT DEFAULT 0,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
/* DATOS DE EJEMPLO PARA TIPOS DE USUARIOS
insert into catalogos.tipos_usuarios(nombre_tipo_usuario)
values('Administrador'), ('Reclutador'), ('Cliente')*/


/*
--Tabla: Beneficios extras de puesto - Tabla pendiente no incorporada por el momento
CREATE TABLE catalogos.beneficios (
    id_beneficio SERIAL PRIMARY KEY,
    nombre_beneficio VARCHAR(150) NOT NULL,
    descripcion TEXT DEFAULT '',
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
    activo BOOLEAN NOT NULL DEFAULT TRUE
);
--Datos kernel
INSERT INTO catalogos.beneficios 
(nombre_beneficio, descripcion)
VALUES
('Transporte', 'Apoyo o ruta de transporte para colaboradores'),
('Comedor', 'Comedor subsidiado o gratuito'),
('Vales de despensa', 'Vales otorgados como prestación adicional'),
('Fondo de ahorro', 'Aportación de fondo de ahorro'),
('Seguro de vida', 'Seguro de vida para el colaborador'),
('Bono de puntualidad', 'Bono por puntualidad'),
('Bono de asistencia', 'Bono por asistencia'),
('Prestaciones de ley', 'Prestaciones conforme a la ley');
*/

CREATE TABLE catalogos.modalidades(
	id_modalidad BIGSERIAL PRIMARY KEY,
	nombre_modalidad VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT '',
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);

INSERT INTO catalogos.modalidades
(nombre_modalidad, descripcion)
VALUES
('Presencial', 'El trabajo se realiza físicamente en la empresa o sucursal'),
('Remoto', 'El trabajo se realiza desde casa o fuera de oficina'),
('Híbrido', 'Combina trabajo presencial y remoto');

CREATE TABLE catalogos.tipos_jornada(
	id_tipo_jornada BIGSERIAL PRIMARY KEY,
	nombre_tipo_jornada VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT '',
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);

INSERT INTO catalogos.tipos_jornada
(nombre_tipo_jornada, descripcion)
VALUES
('Tiempo completo', 'Jornada laboral completa'),
('Medio tiempo', 'Jornada parcial o reducida'),
('Por horas', 'Trabajo calculado por horas laboradas'),
('Fines de semana', 'Jornada enfocada en sábados y domingos'),
('Temporal', 'Jornada por periodo determinado');

CREATE TABLE catalogos.tipos_turno (
	id_tipo_turno BIGSERIAL PRIMARY KEY,
	nombre_tipo_turno VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT '',
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
INSERT INTO catalogos.tipos_turno
(nombre_tipo_turno, descripcion)
VALUES
('Fijo', 'El candidato trabaja siempre el mismo turno'),
('Rotativo', 'El candidato rota entre diferentes turnos'),
('A elegir', 'El candidato puede elegir entre los turnos disponibles'),
('Mixto', 'Puede combinar diferentes horarios según operación');

CREATE TABLE catalogos.estatus_vacante(
	id_estatus_vacante BIGSERIAL PRIMARY KEY,
	nombre_estatus_vacante VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT '',
	permite_postulaciones BOOLEAN NOT NULL DEFAULT FALSE,
	es_final BOOLEAN NOT NULL DEFAULT FALSE,
	orden INT NOT NULL DEFAULT 1,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
INSERT INTO catalogos.estatus_vacantes
(nombre_estatus_vacante, descripcion, permite_postulaciones, es_final)
VALUES
('Borrador', 'La vacante está capturada pero aún no se publica', 0, 0),
('Abierta', 'La vacante está activa y recibe candidatos', 1, 0),
('Pausada', 'La vacante está detenida temporalmente', 0, 0),
('Cubierta', 'La vacante ya fue cubierta', 0, 1),
('Cerrada', 'La vacante fue cerrada', 0, 1),
('Cancelada', 'La vacante fue cancelada antes de cubrirse', 0, 1);