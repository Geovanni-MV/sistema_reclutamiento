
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


CREATE OR REPLACE FUNCTION seguridad.registrar_actualizar_usuario(
	p_id_usuario int DEFAULT 0,
	p_nombres VARCHAR(150) DEFAULT '',
	p_apellidos VARCHAR(150) DEFAULT '',
	p_telefono varchar(15) DEFAULT '',
	p_correo_electronico VARCHAR(150) DEFAULT '',
	p_id_empresa INT DEFAULT NULL,
	p_id_tipo_usuario INT DEFAULT 0,
	p_clave_hash TEXT DEFAULT ''
)
RETURNS TABLE(
    estatus boolean,
    mensaje TEXT,
    errores text[]
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_errores TEXT[] := '{}';
	v_mensaje TEXT := 'Pendiente';
BEGIN

	-- VALIDACIONES

	-- nombres
	IF trim(p_nombres) = '' THEN
		v_errores := array_append(v_errores, 'Los nombres son requeridos');
	END IF;

	-- apellidos
	IF trim(p_apellidos) = '' THEN
		v_errores := array_append(v_errores, 'Los apellidos son requeridos');
	END IF;

	-- telefono
	IF trim(p_telefono) = '' THEN
		v_errores := array_append(v_errores, 'El número de teléfono es requerido');
	ELSIF EXISTS (
		SELECT 1 
		FROM seguridad.usuarios 
		WHERE telefono = trim(p_telefono) 
		AND id_usuario <> p_id_usuario 
		AND activo = 1
	) THEN
		v_errores := array_append(v_errores, 'El número de teléfono ya ha sido registrado');
	END IF;

	-- correo
	IF trim(p_correo_electronico) = '' THEN
		v_errores := array_append(v_errores, 'El correo electrónico es requerido');
	ELSIF EXISTS (
		SELECT 1 
		FROM seguridad.usuarios 
		WHERE correo_electronico = trim(p_correo_electronico) 
		AND id_usuario <> p_id_usuario 
		AND activo = 1
	) THEN
		v_errores := array_append(v_errores, 'El correo electrónico ya ha sido registrado');
	END IF;

	-- tipo de usuario
	IF p_id_tipo_usuario = 0 THEN
		v_errores := array_append(v_errores, 'El tipo de usuario es requerido.');
	END IF;

	-- contraseña (solo en insert)
	IF p_id_usuario = 0 AND trim(p_clave_hash) = '' THEN
		v_errores := array_append(v_errores, 'La contraseña es requerida');
	END IF;

	-- SI HAY ERRORES
	IF coalesce(array_length(v_errores, 1), 0) > 0 THEN
		v_mensaje := 'No fue posible guardar los datos.';
		RETURN QUERY SELECT false, v_mensaje, v_errores;
		RETURN;
	END IF;

	-- INSERT / UPDATE
	IF p_id_usuario = 0 THEN
		INSERT INTO seguridad.usuarios(
			nombres, 
			apellidos, 
			telefono, 
			correo_electronico,
			id_empresa,
			id_tipo_usuario,
			clave_hash
		)
		VALUES(
			trim(p_nombres), 
			trim(p_apellidos), 
			trim(p_telefono), 
			trim(p_correo_electronico),
			p_id_empresa,
			p_id_tipo_usuario,
			trim(p_clave_hash)
		);

		RETURN QUERY 
		SELECT true, 'Usuario registrado con éxito.', ARRAY[]::text[];

	ELSE

		IF EXISTS(SELECT 1 FROM seguridad.usuarios where id_usuario = p_id_usuario AND activo = 1) THEN
			UPDATE seguridad.usuarios
				SET
					nombres = trim(p_nombres),
					apellidos = trim(p_apellidos),
					telefono = trim(p_telefono),
					correo_electronico = trim(p_correo_electronico),
					id_empresa = p_id_empresa,
					id_tipo_usuario = p_id_tipo_usuario,
					fecha_actualizacion = NOW()
				WHERE id_usuario = p_id_usuario;
	
			RETURN QUERY SELECT true, 'Usuario actualizado con éxito.', ARRAY[]::text[];
		ELSE 
			v_mensaje := 'No fue posible guardar los datos.';
			v_errores := array_append(v_errores, 'El usuario no fue encontrado.');
			RETURN QUERY SELECT false, v_mensaje, v_errores;
		END IF;
	END IF;
END;
$$;
