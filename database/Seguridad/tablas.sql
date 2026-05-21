CREATE SCHEMA seguridad;


-----------------------------------------
-----TABLAS DEL ESQUEMA DE SEGURIDAD-----
-----------------------------------------
--Tabla: usuarios
CREATE TABLE seguridad.usuarios(
	id_usuario BIGSERIAL PRIMARY KEY,
	nombres VARCHAR(150) NOT NULL,
	apellidos VARCHAR(150) NOT NULL,
	telefono varchar(15) NOT NULL,
	correo_electronico VARCHAR(150) NOT NULL,
	
	id_empresa INT DEFAULT NULL,
	id_tipo_usuario INT DEFAULT NULL,
	clave_hash TEXT NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Tabla: Permisos
CREATE TABLE seguridad.permisos(
	id_permiso BIGSERIAL PRIMARY KEY,
	id_usuario INT NOT NULL,
	id_menu INT,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Tabla: Menu
CREATE TABLE seguridad.menu(
	id_menu BIGSERIAL PRIMARY KEY,
	id_menu_padre INT DEFAULT NULL,
	es_padre SMALLINT DEFAULT 0,
	es_collapsable SMALLINT DEFAULT 0,
	nombre_menu VARCHAR(150) NOT NULL,
	icono_clase VARCHAR(150) DEFAULT NULL,
	orden INT DEFAULT NULL,
	ruta VARCHAR(150) DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Tabla: Vinculacion de permisos a las acciones
CREATE TABLE seguridad.permisos_accion(
	id_permiso_accion BIGSERIAL PRIMARY KEY,
	id_tipo_permiso INT DEFAULT NULL,
	id_permiso INT DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT DEFAULT 1
);
--Tabla: Tipos de Permisos
CREATE TABLE seguridad.tipos_permisos(
	id_tipo_permiso BIGSERIAL PRIMARY KEY,
	nombre_tipo_permiso VARCHAR(150),
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT DEFAULT 1
);
--Tabla: Tipos de Usuarios
CREATE TABLE seguridad.tipos_usuarios(
	id_tipo_usuario BIGSERIAL PRIMARY KEY,
	nombre_tipo_usuario VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);