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
	id_rol INT DEFAULT NULL,
	clave_hash TEXT NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
/**

*/
--Tabla: Permisos
/*
CREATE TABLE seguridad.permisos(
	id_permiso BIGSERIAL PRIMARY KEY,
	id_usuario INT NOT NULL,
	id_menu INT,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);*/
--Tabla: Menu
CREATE TABLE seguridad.menu(
	id_menu BIGSERIAL PRIMARY KEY,
	id_menu_padre INT DEFAULT NULL,
	es_padre BOOLEAN NOT NULL DEFAULT FALSE,
	es_colapsable BOOLEAN NOT NULL DEFAULT FALSE,
	nombre_menu VARCHAR(150) NOT NULL,
	icono_clase VARCHAR(150) DEFAULT NULL,
	descripcion TEXT DEFAULT NULL,
	orden INT DEFAULT NULL,
	ruta VARCHAR(150) DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
--Tabla: Vinculacion de permisos de las acciones a roles(Permisos predefinidos)
CREATE TABLE seguridad.permisos_roles(
	id_permiso_rol BIGSERIAL PRIMARY KEY,
	id_tipo_permiso INT DEFAULT NULL,
	id_rol INT DEFAULT NULL,
	id_menu INT DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
--Tabla: Vinculacion de permisos de las acciones a Usuarios(Permisos personalizados por usuarios)
CREATE TABLE seguridad.permisos_usuarios(
	id_permiso_usuario BIGSERIAL PRIMARY KEY,
	id_permiso INT DEFAULT NULL,
	id_usuario INT DEFAULT NULL,
	id_menu INT DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
--Tabla: Permisos
CREATE TABLE seguridad.permisos(
	id_permiso BIGSERIAL PRIMARY KEY,
	nombre_permiso VARCHAR(150),
	descripcion TEXT DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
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
--Tabla: Tipos de Roles
CREATE TABLE seguridad.roles(
	id_rol BIGSERIAL PRIMARY KEY,
	nombre_rol VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
/**Query para generar los roles(Datos Kernel)
INSERT INTO seguridad.roles (
    id_rol,
    nombre_rol,
    descripcion
) VALUES
(
    1,
    'Superadministrador',
    'Acceso total al sistema, configuración global, usuarios y catálogos.'
),
(
    2,
    'Administrador',
    'Administración operativa del sistema, vacantes, empresas, sedes y reportes.'
),
(
    3,
    'RRHH Interno',
    'Consulta de información operativa y acceso a reportes internos.'
),
(
    4,
    'RRHH Externo',
    'Consulta de información y acceso a reportes autorizados.'
),
(
    5,
    'Reclutador',
    'Captura y administración de vacantes y candidatos.'
);*/