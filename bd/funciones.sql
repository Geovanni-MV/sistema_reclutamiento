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
    mensaje varchar(150)
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_estatus boolean default true;
	v_mensaje varchar(150) default 'Pendiente';
BEGIN
	--validaciones de campos vacios y duplicidad
	--nombres
	IF p_nombres = '' THEN
		v_estatus := false;
		v_mensaje  := 'Los nombres son requeridos';
	END  IF;
	--apellidos
	IF v_estatus  AND p_apellidos = '' THEN
		v_estatus := false;
		v_mensaje  := 'Los apellidos son requeridos';
	END  IF;
	--telefono - sin duplicidad
	IF v_estatus  AND p_telefono = '' THEN
		v_estatus := false;
		v_mensaje  := 'El número de telefono es requerido';
	ELSIF EXISTS(SELECT 1 FROM seguridad.usuarios WHERE telefono = trim(p_telefono) AND id_usuario <> p_id_usuario AND activo = true) THEN
		v_estatus := false;
		v_mensaje  := 'El número de telefono ya ah sido registrado.';
	END IF;
	--correo electronico - sin duplicidad
	IF v_estatus  AND p_correo_electronico = '' THEN
		v_estatus := false;
		v_mensaje  := 'El correo electrónico es requerido';
	ELSIF EXISTS(SELECT 1 FROM seguridad.usuarios WHERE correo_electronico = trim(p_correo_electronico) AND id_usuario <> p_id_usuario AND activo = true) THEN
		v_estatus := false;
		v_mensaje  := 'El correo electrónico ya ah sido registrado.';
	END IF;
	
	--La clave/contraseña es requerida
	IF v_estatus AND p_id_usuario = 0  AND p_clave_hash = '' THEN
		v_estatus := false;
		v_mensaje  := 'El la contraseña es requerida es requerido';
	END  IF;
	--Generacion de registros si el p_usuario es igual a 0 realiza registro, si no realiza actualizacion
	IF v_estatus THEN 
		IF p_id_usuario = 0 THEN
			INSERT INTO seguridad.usuarios(
			nombres, 
			apellidos, 
			telefono, 
			correo_electronico, 
			clave_hash)
			Values(
			trim(p_nombres), 
			trim(p_apellidos), 
			trim(p_telefono), 
			trim(p_correo_electronico), 
			trim(p_clave_hash));
			--Cambio de estatus y mensaje para return
			v_estatus := true;
			v_mensaje  := 'Usuario registrado con exito.';
		ELSE
			UPDATE seguridad.usuarios
				SET
				nombres = trim(p_nombres),
				apellidos = trim(p_apellidos),
				telefono = trim(p_telefono),
				correo_electronico = trim(p_correo_electronico)
			WHERE id_usuario = p_id_usuario;
			--Cambio de estatus y mensaje para return
			v_estatus := true;
			v_mensaje  := 'Usuario actualizado con exito.';
		END IF;
	END IF;
	
	
	RETURN QUERY SELECT v_estatus as estatus, v_mensaje as mensaje;
	
END;
$$;