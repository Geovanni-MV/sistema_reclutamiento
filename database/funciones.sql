CREATE OR REPLACE FUNCTION seguridad.registrar_actualizar_usuario(
	p_id_usuario int DEFAULT 0,
	p_nombres VARCHAR(150) DEFAULT '',
	p_apellidos VARCHAR(150) DEFAULT '',
	p_telefono varchar(15) DEFAULT '',
	p_correo_electronico VARCHAR(150) DEFAULT '',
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
		AND activo = true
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
		AND activo = true
	) THEN
		v_errores := array_append(v_errores, 'El correo electrónico ya ha sido registrado');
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

	-- 🔹 INSERT / UPDATE
	IF p_id_usuario = 0 THEN
		INSERT INTO seguridad.usuarios(
			nombres, 
			apellidos, 
			telefono, 
			correo_electronico, 
			clave_hash
		)
		VALUES(
			trim(p_nombres), 
			trim(p_apellidos), 
			trim(p_telefono), 
			trim(p_correo_electronico), 
			trim(p_clave_hash)
		);

		RETURN QUERY 
		SELECT true, 'Usuario registrado con éxito', ARRAY[]::text[];

	ELSE
		UPDATE seguridad.usuarios
		SET
			nombres = trim(p_nombres),
			apellidos = trim(p_apellidos),
			telefono = trim(p_telefono),
			correo_electronico = trim(p_correo_electronico)
		WHERE id_usuario = p_id_usuario;

		RETURN QUERY 
		SELECT true, 'Usuario actualizado con éxito', ARRAY[]::text[];
	END IF;

END;
$$;