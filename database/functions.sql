
--Funcion que trae informacion de menus padres
CREATE OR REPLACE FUNCTION seguridad.consulta_menu_opciones_padre(
	p_id_usuario int default 0
)
RETURNS TABLE(
	id_permiso bigint,
	id_menu int,
	es_padre smallint,
	es_collapsable smallint,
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
		sm.es_collapsable,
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

--Funcion que trae informacion de menus hijos por menu padre
CREATE OR REPLACE FUNCTION seguridad.consulta_menu_opciones_padre(
	p_id_usuario int default 0,
	p_id_menu_padre int default 0,
	p_id_menu_padre int default 0
)
RETURNS TABLE(
	id_permiso bigint,
	id_menu int,
	es_padre smallint,
	es_collapsable smallint,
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
		sm.es_collapsable,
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
		sm.id_menu_padre = p_id_menu_padre AND
		stp.id_tipo_permiso = 1 AND
		sp.activo = 1 AND
		sm.activo = 1 AND
		spa.activo = 1 AND
		stp.activo = 1 AND
		sm.es_padre = 0
	ORDER BY sm.orden ASC;
END;

$$
