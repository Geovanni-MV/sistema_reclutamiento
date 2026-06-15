CREATE SCHEMA reclutamiento;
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
    activo BOOLEAN DEFAULT TRUE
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
	activo BOOLEAN DEFAULT TRUE
);
--Tabla: Citas
CREATE TABLE catalogos.citas(
	id_citas BIGSERIAL PRIMARY KEY,
	id_postulacion INT NOT NULL,
	estatus_cita INT NOT NULL,
	fecha_cita TIMESTAMP DEFAULT NULL,
	notas TEXT DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN NOT NULL DEFAULT TRUE
);
--Tabla: Vacantes
CREATE TABLE reclutamiento.vacantes(
	id_vacante BIGSERIAL PRIMARY KEY,
	--Relacion con Empresa
	id_empresa INT NOT NULL,--id empresa 1: DUNOSUSA
	--Datos informativos de la vacante para el candidato
	nombre_vacante VARCHAR(150) NOT NULL, --DATO OBLIGATORIO
	descripcion TEXT DEFAULT '', --OPCIONAL
	--DIAS DE ENTREVISTA
	lunes_dia_entrevista BOOLEAN DEFAULT FALSE,
	martes_dia_entrevista BOOLEAN DEFAULT FALSE,
	miercoles_dia_entrevista BOOLEAN DEFAULT FALSE,
	jueves_dia_entrevista BOOLEAN DEFAULT FALSE,
	viernes_dia_entrevista BOOLEAN DEFAULT FALSE,
	sabado_dia_entrevista BOOLEAN DEFAULT FALSE,
	domingo_dia_entrevista BOOLEAN DEFAULT FALSE,

	horario_entrevista VARCHAR(150) DEFAULT '', --Ejemplo: 10:00 AM - Ejemplo: 5:00 PM
	id_sede_entrevista INT DEFAULT NULL,
	id_modalidad INT DEFAULT 0, --Presencial
	id_tipo_jornada INT DEFAULT 0,
	id_tipo_turno INT DEFAULT 0,
	--Gestor de Horarios -- Matutino
	tiene_turno_matutino BOOLEAN DEFAULT FALSE,
	horario_matutino VARCHAR(150) DEFAULT '',
	comentario_extra_horario_matutino TEXT DEFAULT '',
	--Vespertino
	tiene_turno_vespertino BOOLEAN DEFAULT FALSE,
	horario_vespertino VARCHAR(150) DEFAULT '',
	comentario_extra_horario_vespertino TEXT DEFAULT '',
	--Nocturno
	tiene_turno_nocturno BOOLEAN DEFAULT FALSE,
	horario_nocturno VARCHAR(150) DEFAULT '',
	comentario_extra_horario_nocturno TEXT DEFAULT '',
	--DIAS DE JORNADA
	lunes_dia_jornada BOOLEAN DEFAULT FALSE,
	martes_dia_jornada BOOLEAN DEFAULT FALSE,
	miercoles_dia_jornada BOOLEAN DEFAULT FALSE,
	jueves_dia_jornada BOOLEAN DEFAULT FALSE,
	viernes_dia_jornada BOOLEAN DEFAULT FALSE,
	sabado_dia_jornada BOOLEAN DEFAULT FALSE,
	domingo_dia_jornada BOOLEAN DEFAULT FALSE,
	--Sueldos
	sueldo_semanal NUMERIC(10, 2) NOT NULL, --Ejemplo: 2900
	sueldo_quincenal NUMERIC(10, 2) NOT NULL, --Ejemplo: 2900 * 15(dos semanas)
	sueldo_mensual NUMERIC(10, 2) NOT NULL, --Ejemplo: 2900 * 30(Mes laboral estandar)
	--Validaciones de datos
	edad_minima INT DEFAULT 0, --Determinar un edad minima o sin edad minima
	edad_maxima INT DEFAULT 0, --Determinar un edad maxima o sin edad maxima
	id_genero_admitido INT DEFAULT 0, --Masculino/Femenino/Ambos
	id_escolaridad_min INT DEFAULT 0, --Determinar alguna o sin importancia
	id_escolaridad_max INT DEFAULT 0, --Determinar alguna o sin importancia
	requiere_carta_laboral BOOLEAN DEFAULT FALSE, -- 0: No requiere - 1: Si requiere
	requiere_carta_recomendacion BOOLEAN DEFAULT FALSE, -- 0: No requiere - 1: Si requiere
	requiere_rfc BOOLEAN DEFAULT FALSE, -- 0: No requiere - 1: Si requiere
	requiere_nss BOOLEAN DEFAULT FALSE, -- 0: No requiere - 1: Si requiere
	--Extras
	id_estatus_vacante INT DEFAULT 1, --Abierta/Cerrada
	--Control de cambios
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,

	activo BOOLEAN DEFAULT TRUE
);
--Tabla de Localidades disponibles a vacantes
CREATE TABLE reclutamiento.vacantes_localidades(
	id_vacante_localidad BIGSERIAL PRIMARY KEY,
	id_vacante INT NOT NULL,
	id_localidad INT NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN DEFAULT TRUE
);
--Tabla: Empresas
CREATE TABLE reclutamiento.empresas(
	id_empresa BIGSERIAL PRIMARY KEY,
	nombre_empresa VARCHAR(150) NOT NULL,
	img_logo_url TEXT DEFAULT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN DEFAULT TRUE
);
--Tabla: Sedes
CREATE TABLE reclutamiento.sedes(
	id_sede BIGSERIAL PRIMARY KEY,
	id_empresa INT NOT NULL,
	nombre_sede VARCHAR(150) NOT NULL,
	direccion TEXT NOT NULL,
	colonia VARCHAR(150) NOT NULL,
	municipio VARCHAR(150) NOT NULL,
	estado VARCHAR(150) NOT NULL,
	codigo_postal varchar(10) NOT NULL,
	referencia_ubicacion TEXT DEFAULT '',
	latitud TEXT NOT NULL,
	longitud TEXT NOT NULL,
	admite_entrevistas BOOLEAN DEFAULT FALSE,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN DEFAULT TRUE
);
--Tabla: Vinculación de vacante a sedes
CREATE TABLE reclutamiento.vacantes_sedes(
	id_vacante_sede BIGSERIAL PRIMARY KEY,
	id_sede BIGINT NOT NULL,
	id_empresa BIGINT NOT NULL,
	id_vacante BIGINT NOT NULL,
	id_estatus_vacante_sede BIGINT NOT NULL,
	numero_vacantes_disponibles INT DEFAULT 0, --Numero de vacantes disponbles en la sede
	mantener_abierta BOOLEAN DEFAULT FALSE, --Mantiene la vacante abierta sin importar el numero de vacantes
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN DEFAULT TRUE
);
--Tabla: Estatus de Vacante Por Sede - Kernel

CREATE TABLE reclutamiento.estatus_vacantes_sedes(
	id_estatus_vacante_sede BIGSERIAL PRIMARY KEY,
	nombre_estatus_vacante_sede VARCHAR(150) NOT NULL,
	color_class VARCHAR(50) NOT NULL,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN DEFAULT TRUE
);

INSERT INTO reclutamiento.estatus_vacantes_sedes(nombre_estatus_vacante_sede)VALUES
('Abierta', 'green'), ('Cubierta', 'amber'), ('Pausada', 'amber'), ('Cerrada', 'red'), ('Cancelada', 'red');
--Preguntas personalizadas para empresas
CREATE TABLE reclutamiento.preguntas_personalizadas_empresas(
	id_pregunta_personalizada_empresa BIGSERIAL PRIMARY KEY,
	id_empresa BIGINT NOT NULL,
	titulo_pregunta VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	placeholder VARCHAR(150) DEFAULT NULL,
	id_tipo_campo INT DEFAULT NULL,
	id_condicional INT DEFAULT NULL,
	valor_esperado_condicional VARCHAR(150) DEFAULT NULL,
	respuesta_requerida BOOL DEFAULT NULL,
	orden INT NOT NULL DEFAULT 1,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN DEFAULT TRUE
);
--Preguntas personalizadas para vacantes
CREATE TABLE reclutamiento.preguntas_personalizadas_vacantes(
	id_pregunta_personalizada_vacantes BIGSERIAL PRIMARY KEY,
	id_vacante BIGINT NOT NULL,
	titulo_pregunta VARCHAR(150) NOT NULL,
	descripcion TEXT DEFAULT NULL,
	placeholder VARCHAR(150) DEFAULT NULL,
	id_tipo_campo INT DEFAULT NULL,
	id_condicional INT DEFAULT NULL,
	valor_esperado_condicional VARCHAR(150) DEFAULT NULL,
	respuesta_requerida BOOL DEFAULT NULL, 
	orden INT NOT NULL DEFAULT 1,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN DEFAULT TRUE
);
--Tipos de condicionales(Datos Kernel)
CREATE TABLE reclutamiento.tipos_condicionales(
	id_tipo_condicional BIGSERIAL PRIMARY KEY,
	nombre_condicional VARCHAR(150) DEFAULT  '',
	operador_logica VARCHAR(150) DEFAULT '',
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN DEFAULT TRUE
);
INSERT INTO reclutamiento.tipos_condicionales
(nombre_condicional, operador_logica)
VALUES
('Es igual a', '='),
('Es diferente de', '<>'),
('Es mayor que', '>'),
('Es mayor o igual que', '>='),
('Es menor que', '<'),
('Es menor o igual que', '<='),
('Está entre', 'BETWEEN'),
('Contiene', 'LIKE'),
('No contiene', 'NOT LIKE'),
('Tiene respuesta', 'IS NOT NULL'),
('No tiene respuesta', 'IS NULL');
--Tipos de campos(Datos kernel)
CREATE TABLE reclutamiento.tipos_campos(
	id_tipo_campo BIGSERIAL PRIMARY KEY,
	nombre_tipo_campo varchar(150) default '',
	tipo_campo_html varchar(150) default '',
	requiere_opciones BOOLEAN DEFAULT FALSE,
	fecha_registro timestamp default NOW(),
	fecha_actualizacion timestamp default null,
	activo BOOLEAN DEFAULT TRUE
);
--Datos Kernel

insert into reclutamiento.tipos_campos(
	nombre_tipo_campo,
	tipo_campo_html,
	requiere_opciones
)VALUES('Texto corto', 'text', FALSE),
('Texto largo', 'textarea', FALSE),
('Número', 'number', FALSE),
('Fecha', 'date', FALSE),
('Lista desplegable', 'select', TRUE),
('Opción única', 'radio', TRUE),
('Opcion multiple', 'checkbox', TRUE);
--Opciones por pregunta de empresa
CREATE TABLE reclutamiento.opciones_respuesta_preguntas_empresa(
	id_opcion_respuesta_empresa BIGSERIAL PRIMARY KEY,
	id_pregunta_personalizada_empresa INT NOT NULL DEFAULT 0,
	nombre_opcion VARCHAR(150) DEFAULT '',
	valor VARCHAR(150) DEFAULT '',
	es_valor_esperado BOOLEAN DEFAULT FALSE,
	orden INT DEFAULT 0,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN DEFAULT TRUE
);
--Opciones por pregunta de vacante
CREATE TABLE reclutamiento.opciones_respuesta_preguntas_vacante(
	id_opcion_respuesta_vacante BIGSERIAL PRIMARY KEY,
	id_pregunta_personalizada_vacante INT NOT NULL DEFAULT 0,
	nombre_opcion VARCHAR(150) DEFAULT '',
	valor VARCHAR(150) DEFAULT '',
	es_valor_esperado BOOLEAN DEFAULT FALSE,
	orden INT DEFAULT 0,
	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN DEFAULT TRUE
);

--Tabla: Vinculacion de beneficios a vacante - Tabla pendiente no incorporada por el momento
CREATE TABLE reclutamiento.vacantes_beneficios(
	id_vacante_beneficios BIGSERIAL PRIMARY KEY,
	id_vacante INT NOT NULL,
	id_beneficio INT NOT NULL

	detalle TEXT DEFAULT '', -- Ejemplo: $1,20 mensuales, Comedor subsidiado al 50%

	total_beneficio NUMERIC(10, 2), DEFAULT NULL, -- Opcional - Guarda porcentaje o monto fijo
	porcentaje NUMERIC(5, 2) DEFAULT NULL, -- Opcional 

	fecha_registro TIMESTAMP DEFAULT NOW(),
	fecha_actualizacion TIMESTAMP DEFAULT NULL,
	activo BOOLEAN DEFAULT TRUE
);
