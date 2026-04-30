CREATE SCHEMA reclutamiento;
CREATE SCHEMA catalogos;
CREATE SCHEMA seguridad;

---------------------------------------------
-----TABLAS DEL ESQUEMA DE RECLUTAMIENTO-----
---------------------------------------------
--Tabla: Candidatos
CREATE TABLE reclutamiento.candidatos (
    id_candidato BIGSERIAL PRIMARY KEY,
    nombres_candidato VARCHAR(150) NOT NULL,
    apellidos_candidato VARCHAR(150) NOT NULL,
    telefono VARCHAR(15) NOT NULL,
    correo_electronico VARCHAR(150) DEFAULT NULL,
    fecha_nacimiento DATE NOT NULL,
    edad int NOT NULL,
    id_genero int NOT NULL,
    id_estado_civil int NOT NULL,
    id_escolaridad int NOT NULL,
    id_localidad int NOT NULL,
	colonia varchar(150) NOT NULL,
	empresa_ultimo_trabajo varchar(150) DEFAULT NULL,
	id_tiempo_ultimo_trabajo int DEFAULT NULL,
	sueldo_mes_ultimo_trabajo decimal(10, 2),
	carta_recomendacion varchar(150) DEFAULT NULL,
	carta_laboral varchar(150) DEFAULT NULL,
	id_estatus_rfc int NOT NULL,
	id_estatus_nss int NOT NULL,
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT NULL,
    activo SMALLINT NOT NULL DEFAULT 1
);


--Tabla: Postulaciones
CREATE TABLE  reclutamiento.postulaciones (
	id_postulacion BIGSERIAL PRIMARY KEY,
	id_candidato INT NOT NULL,
	id_vacante INT NOT NULL,
	respuestas_personalizadas JSONB DEFAULT NULL,
	id_ultimo_estatus INT NOT NULL,
	fecha_entrevista DATE NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);

--Tabla: Vacantes
CREATE TABLE reclutamiento.vacantes(
	id_vacante BIGSERIAL PRIMARY KEY,
	id_empresa INT NOT NULL,
	nombre_vacante VARCHAR(150) NOT NULL,
	descripcion TEXT NOT NULL,
	dias_entrevista TEXT[] NOT NULL,
	horario_entrevista VARCHAR(150) NOT NULL,
	plazas INT NOT NULL,
	preguntas_vacante JSON DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Tabla de Localidades disponibles a vacantes
CREATE TABLE reclutamiento.vacantes_localidades(
	id_vacante_localidad BIGSERIAL PRIMARY KEY,
	id_vacante INT NOT NULL,
	id_localidad INT NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Tabla: Empresas
CREATE TABLE reclutamiento.empresas(
	id_empresa BIGSERIAL PRIMARY KEY,
	nombre_empresa VARCHAR(150) NOT NULL,
	img_logo_url TEXT NOT NULL,
	preguntas_empresa JSON DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Preguntas personalizadas para empresas
CREATE TABLE reclutamiento.preguntas_personalizadas_empresas(
	id_pregunta_personalizada BIGSERIAL PRIMARY KEY,
	id_empresa BIGINT NOT NULL,
	orden INT NOT NULL DEFAULT 1,
	titulo_pregunta VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	id_tipo_respuesta INT DEFAULT NULL,
	placeholder VARCHAR(150) DEFAULT NULL,
	condicional VARCHAR(150) DEFAULT NULL,
	valor_esperado_condicional VARCHAR(150) DEFAULT NULL,
	respuesta_requerida BOOL DEFAULT NULL,
	opciones_respuesta JSONB DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
--Preguntas personalizadas para vacantes
CREATE TABLE reclutamiento.preguntas_personalizadas_vacantes(
	id_pregunta_personalizada BIGSERIAL PRIMARY KEY,
	id_vacante BIGINT NOT NULL,
	orden INT NOT NULL DEFAULT 1,
	titulo_pregunta VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	id_tipo_respuesta INT DEFAULT NULL,
	placeholder VARCHAR(150) DEFAULT NULL,
	condicional VARCHAR(150) DEFAULT NULL,
	valor_esperado_condicional VARCHAR(150) DEFAULT NULL,
	respuesta_requerida BOOL DEFAULT NULL,
	opciones_respuesta JSONB DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo SMALLINT NOT NULL DEFAULT 1
);
CREATE TABLE reclutamiento.tipos_campos(
	id_tipo_campo BIGSERIAL PRIMARY KEY,
	nombre_tipo_campo varchar(150) default '',
	tipo_campo_html varchar(150) default '',
	fecha_registro timestamp default NOW(),
	fecha_actualizacion timestamp default null,
	activo smallint default 1
);
--Datos Kernel

insert into reclutamiento.tipos_campos(
	nombre_tipo_campo,
	tipo_campo_html
)VALUES('Texto corto', 'text'),
('Texto largo', 'textarea'),
('Número', 'number'),
('Fecha', 'date'),
('Lista desplegable', 'select'),
('Opción única', 'radio'),
('Opcion multiple', 'checkbox')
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
INSERT INTO catalogos.tipos_inputs
(nombre_tipo_input, valor_tipo_input)
VALUES
('Texto corto', 'text'),
('Texto largo', 'textarea'),
('Número', 'number'),
('Fecha', 'date'),
('Correo electrónico', 'email'),
('Teléfono', 'tel'),
('Lista desplegable', 'select'),
('Opción única', 'radio'),
('Casillas múltiples', 'checkbox'),
('Archivo', 'file'),
('Sí / No', 'boolean');
--Tabla: Tipos de inputs(actualmente datos kernel sin modulo de registro/actualizacion de datos)
CREATE TABLE catalogos.tipos_inputs(
  id_tipo_input BIGSERIAL PRIMARY KEY,
  nombre_tipo_input VARCHAR(50) NOT NULL,
  valor_tipo_input VARCHAR(50) NOT NULL UNIQUE,
  fecha_registro TIMESTAMP DEFAULT NOW(),
  fecha_actualizacion TIMESTAMP DEFAULT NULL,
  activo SMALLINT DEFAULT 1
);
--Registro de datos kernel para la tabla de tipos de inputs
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