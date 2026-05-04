CREATE SCHEMA catalogos;
---------------------------------------------
-----TABLAS DEL ESQUEMA DE CATALOGOS---------
---------------------------------------------
--Tabla: Localidades
CREATE TABLE catalogos.localidades(
	id_localidad BIGSERIAL PRIMARY KEY,
	nombre_localidad VARCHAR(150),
	nombre_estado VARCHAR(150) NOT NULL,
	codigo_postal VARCHAR(10) NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);

--Tabla: Genero
CREATE TABLE catalogos.genero(
	id_genero BIGSERIAL PRIMARY KEY,
	nombre_genero VARCHAR(150) NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Tabla: Estados Civiles

CREATE TABLE catalogos.estados_civiles(
	id_estado_civil BIGSERIAL PRIMARY KEY,
	nombre_estado_civil VARCHAR(150) NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Tabla: Escolaridades
CREATE TABLE catalogos.escolaridades(
	id_escolaridad BIGSERIAL PRIMARY KEY,
	nombre_escolaridad VARCHAR(150) NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Tabla: Tiempo de Labor del Ultimo Trabajo
CREATE TABLE catalogos.tiempos_ultimo_trabajo(
	id_tiempo_ultimo_trabajo BIGSERIAL PRIMARY KEY,
	nombre_tiempo_ultimo_trabajo VARCHAR(150) NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Tabla: Estatus de Documentos
CREATE TABLE catalogos.estatus_documentos(
	id_estatus_documento BIGSERIAL PRIMARY KEY,
	nombre_estatus_documentos VARCHAR(150) NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Tabla: Estatus de Postulacion
CREATE TABLE catalogos.estatus_postulacion(
	id_estatus_postulacion BIGSERIAL PRIMARY KEY,
	nombre_estatus_postulacion VARCHAR(150) NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Tabla: Tipos de Usuarios
CREATE TABLE catalogos.tipos_usuarios(
	id_tipo_usuario BIGSERIAL PRIMARY KEY,
	nombre_tipo_usuario VARCHAR(150) NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);/* DATOS DE EJEMPLO PARA TIPOS DE USUARIOS
insert into catalogos.tipos_usuarios(nombre_tipo_usuario)
values('Administrador'), ('Reclutador'), ('Cliente')*/