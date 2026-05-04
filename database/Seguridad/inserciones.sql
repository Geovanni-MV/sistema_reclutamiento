--select * from seguridad.usuarios;
--select * from seguridad.menu;

--select * from seguridad.tipos_permisos;

--Ejemplo de insercion de menu
INSERT INTO seguridad.menu(
	es_padre,
	es_collapsable,
	nombre_menu,
	icono_clase,
	orden,
	ruta
)VALUES(
	0,
	0,
	'Dashboard',
	'bi bi-speedometer2',
	1,
	'dashboard.home'
);
--Datos Kernel por el momento
INSERT INTO seguridad.tipos_permisos(
	nombre_tipo_permiso
)
VALUES
(
	'Visualizar Modulo' --Tener acceso a la pagina y visualizacion en el menu
),
(
	'Ver Datos' --Ver datos en tabla
),
(
	'Registrar Datos' --Registro de datos nuevos
),
(
	'Actualizar Datos' --Actualizacion de datos existentes
),
(
	'Cambio de Estatus' --Cambio del estatus de activo
);
INSERT INTO seguridad.permisos(
	id_usuario,
	id_menu
)
VALUES
(
	1,
	1
);
INSERT INTO seguridad.permisos_accion(
	id_tipo_permiso,
	id_permiso
)VALUES(
	1,
	1
);

--select * from seguridad.usuarios
--select * from seguridad.menu
--select * from seguridad.tipos_permisos
/*
SELECT 
	sp.id_permiso,
	sp.id_menu,
	sm.es_padre,
	sm.nombre_menu,
	sm.icono_clase,
	sm.orden,
	sm.ruta,
	stp.nombre_tipo_permiso
FROM seguridad.menu sm
INNER JOIN seguridad.permisos AS sp ON sm.id_menu = sp.id_menu
INNER JOIN seguridad.permisos_accion AS spa ON sp.id_permiso = spa.id_permiso
INNER JOIN seguridad.tipos_permisos AS stp ON spa.id_tipo_permiso = stp.id_tipo_permiso
WHERE
	sp.id_usuario = 1 AND
	sp.activo = 1 AND
	sm.activo = 1 AND
	spa.activo = 1 AND
	stp.activo = 1 AND
	stp.id_tipo_permiso = 1
	*/
--Ejemplo de insercion para la tabla de preguntas personalizadas por empresa
INSERT INTO reclutamiento.preguntas_personalizadas_empresas(
	id_empresa,
	orden,
	titulo_pregunta,
	descripcion,
	id_tipo_respuesta,
	placeholder,
	condicional,
	valor_esperado_condicional,
	respuesta_requerida,
	opciones_respuesta
) VALUES
(
	1,
	1,
	'¿Cuántos años tienes?',
	'Solo para mayores de 18 años',
	1,
	'Ingresa tu edad',
	'Mayor que',
	'18',
	true,
	'{}'::jsonb
),
(
	1,
	2,
	'¿En qué municipio vives?',
	'Indica tu municipio actual de residencia',
	1,
	'Ej. Monterrey',
	NULL,
	NULL,
	true,
	'{}'::jsonb
),
(
	1,
	3,
	'¿Tienes disponibilidad para rotar turnos?',
	'Selecciona una opción',
	2,
	NULL,
	'Igual a',
	'Sí',
	true,
	'{"opciones": ["Sí","No"]}'::jsonb
),
(
	1,
	4,
	'¿Cuentas con experiencia previa en el puesto?',
	'Describe brevemente tu experiencia laboral relacionada',
	3,
	'Ej. Tengo 2 años de experiencia en atención a clientes',
	NULL,
	NULL,
	false,
	'{}'::jsonb
);