--Menu padres
INSERT INTO seguridad.menu(es_padre, es_collapsable, nombre_menu, icono_clase, orden,ruta) VALUES
(1, 0, 'Dashboard', 'bi bi-speedometer2', 1, 'dashboard.home'),
(1, 1, 'Reclutamiento', 'bi bi-speedometer2', 2, '#reclutamiento'),
(1, 1, 'Reportes', 'bi bi-speedometer2', 3, '#reportes'),
(1, 1, 'Catálogos', 'bi bi-speedometer2', 4, '#catalogos'),
(1, 1, 'Configuración', 'bi bi-speedometer2', 5, '#configuracion');

--Permisos - Menu
INSERT INTO seguridad.permisos(id_usuario, id_menu) VALUES (1, 1), (1, 2), (1, 3), (1, 4), (1, 5);

--Permisos de Acciones permitidas(Visualizacion)
INSERT INTO seguridad.permisos_accion(id_tipo_permiso,id_permiso)VALUES(1, 1),(1, 2),(1, 3),(1, 4),(1, 5);

--Funcion que trae informacion de menus padres
CREATE OR REPLACE FUNCTION seguridad.consulta_menu_opciones_padre(
	p_id_usuario int default 0
)
RETURNS TABLE(
	id_permiso bigint,
	id_menu int,
	es_padre smallint,
	nombre_menu varchar(150),
	icono_clase varchar(150),
	orden int,
	ruta varchar(150),
	nombre_tipo_permiso varchar(150)
)
LANGUAGE plpgsql
AS $$
BEGIN
	RETURN QUERY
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
		sp.id_usuario = p_id_usuario AND
		sp.activo = 1 AND
		sm.activo = 1 AND
		spa.activo = 1 AND
		stp.activo = 1 AND
		stp.id_tipo_permiso = 1 AND
		sm.es_padre = 1
	ORDER BY sm.orden ASC;
END;
$$


--Menu hijos
INSERT INTO seguridad.menu(es_padre, es_collapsable, id_menu_padre, nombre_menu, icono_clase, orden,ruta)
VALUES
--Reclutamiento
(0,0,2,'Candidatos','',1,'#'),
(0,0,2,'Vacantes','',2,'#'),
(0,0,2,'Postulaciones','',3,'#'),
(0,0,2,'Empresas','',4,'#'),
--Catálogos
(0,0,3,'Géneros','',1,'#'),
(0,0,3,'Estado Civil','',2,'#'),
(0,0,3,'Localidades','',3,'#'),
(0,0,3,'Estatus de Documentos','',4,'#'),
--Configuración
(0,0,4,'Roles','',1,'#'),
(0,0,4,'Módulos','',2,'#'),
(0,0,4,'Usuarios','',3,'#');

--Permisos - Menu
INSERT INTO seguridad.permisos(id_usuario, id_menu) VALUES (1, 6), (1, 7), (1, 8), (1, 9), (1, 10),(1, 11), (1, 12), (1, 13), (1, 14), (1, 15),(1, 16);

--Permisos de Acciones permitidas(Visualizacion)
INSERT INTO seguridad.permisos_accion(id_tipo_permiso,id_permiso)
VALUES
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16);
--Configuracion de Reclutador(ejemplo)
INSERT INTO seguridad.permisos(id_usuario, id_menu)
VALUES
(2, 1),
(2, 2),
(2, 3),
(2, 6), 
(2, 7), 
(2, 8), 
(2, 9);
INSERT INTO seguridad.permisos_accion(id_tipo_permiso,id_permiso)
VALUES
(1, 17),
(1, 18),
(1, 19),
(1, 20),
(1, 21),
(1, 22),
(1, 23);