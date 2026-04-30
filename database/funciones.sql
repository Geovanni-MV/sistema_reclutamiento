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

/*
Funcion para el registro de empresas
*/
CREATE OR REPLACE FUNCTION reclutamiento.registrar_actualizar_empresa(
  p_id_empresa INT DEFAULT 0,
  p_nombre_empresa VARCHAR(150) default ''
)
RETURNS TABLE(
  estatus boolean,
  mensaje text,
  errores text[]
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_errores text[] := '{}';
	v_mensaje text := 'pendiente';
BEGIN

	IF(trim(p_nombre_empresa)) = '' THEN
		v_errores := array_append(v_errores, 'Los nombres son requeridos.');
	END IF;

	IF EXISTS(SELECT 1 FROM reclutamiento.empresas where LOWER(nombre_empresa) = lower(trim(p_nombre_empresa)) AND id_empresa <> p_id_empresa AND activo = 1 ) THEN
		v_errores := array_append(v_errores, 'El nombre de la empresa ya ah sido registrada.');
	END IF;

	-- SI HAY ERRORES
	IF coalesce(array_length(v_errores, 1), 0) > 0 THEN
		v_mensaje := 'No fue posible guardar los datos.';
		RETURN QUERY SELECT false, v_mensaje, v_errores;
		RETURN;
	END IF;

	--INSERT / UPDATE
	IF p_id_empresa = 0 THEN
		INSERT INTO reclutamiento.empresas(nombre_empresa) 
		VALUES(trim(p_nombre_empresa));
		RETURN QUERY 
		SELECT true, 'Empresa registrada con éxito.', ARRAY[]::text[];
	ELSE
		IF EXISTS(SELECT 1 FROM reclutamiento.empresas where id_empresa = p_id_empresa AND activo = 1) THEN
			UPDATE reclutamiento.empresas 
				SET
					nombre_empresa = trim(p_nombre_empresa)
				WHERE id_empresa = p_id_empresa;
			RETURN QUERY SELECT true, 'Empresa actualizada con éxito.', ARRAY[]::TEXT[];
		ELSE
			v_mensaje := 'No fue posible guardar los datos.';
			v_errores := array_append(v_errores, 'La empresa no fue encontrada.');

			RETURN QUERY SELECT false, v_mensaje, v_errores;
		END IF;
	END IF;
END;
$$;


CREATE OR REPLACE FUNCTION reclutamiento.registrar_actualizar_preguntas_perso_x_empresa(
    p_id_empresa INT DEFAULT 0,
    p_preguntas JSONB[] DEFAULT '{}'
)
RETURNS TABLE(
    estatus BOOLEAN,
    mensaje TEXT,
    errores TEXT[]
)
LANGUAGE plpgsql
AS $$
DECLARE
    v_errores TEXT[] := '{}';
    v_mensaje TEXT := 'Proceso completado';
    v_estatus BOOLEAN := TRUE;
    v_pregunta JSONB;
    -- Cambiamos JSON[] por JSONB para evitar conflictos de casteo
    v_opciones_respuesta JSONB; 
BEGIN
    -- 1. Validaciones Iniciales
    IF p_id_empresa = 0 OR p_id_empresa IS NULL THEN
        v_errores := array_append(v_errores, 'El id de la empresa es requerido');
        v_estatus := FALSE;
    END IF;
    
    IF array_length(p_preguntas, 1) IS NULL OR array_length(p_preguntas, 1) = 0 THEN
        v_errores := array_append(v_errores, 'No se recibieron datos de preguntas');
        v_estatus := FALSE;
    END IF;

    -- 2. Procesamiento
    IF v_estatus THEN
        FOREACH v_pregunta IN ARRAY p_preguntas
        LOOP
            -- Extraemos las opciones como JSONB directamente
            -- Usamos -> (retorna objeto/array) en lugar de ->> (retorna texto)
            v_opciones_respuesta := v_pregunta->'opciones_respuesta';

            IF v_pregunta->>'id_pregunta_personalizada' IS NULL OR v_pregunta->>'id_pregunta_personalizada' = '0' THEN
                -- INSERCIÓN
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
                )
                VALUES (
                    p_id_empresa,
                    (v_pregunta->>'orden')::INT,
                    v_pregunta->>'titulo_pregunta',
                    v_pregunta->>'descripcion',
                    (v_pregunta->>'id_tipo_respuesta')::INT,
                    v_pregunta->>'placeholder',
                    v_pregunta->>'condicional',
                    v_pregunta->>'valor_esperado_condicional',
                    (v_pregunta->>'respuesta_requerida')::BOOLEAN,
                    v_opciones_respuesta
                );
            ELSE
                -- ACTUALIZACIÓN
                UPDATE reclutamiento.preguntas_personalizadas_empresas
                SET
                    id_empresa = p_id_empresa,
                    orden = (v_pregunta->>'orden')::INT,
                    titulo_pregunta = v_pregunta->>'titulo_pregunta',
                    descripcion = v_pregunta->>'descripcion',
                    id_tipo_respuesta = (v_pregunta->>'id_tipo_respuesta')::INT,
                    placeholder = v_pregunta->>'placeholder',
                    condicional = v_pregunta->>'condicional',
                    valor_esperado_condicional = v_pregunta->>'valor_esperado_condicional',
                    respuesta_requerida = (v_pregunta->>'respuesta_requerida')::BOOLEAN,
                    opciones_respuesta = v_opciones_respuesta,
                    fecha_actualizacion = NOW()
                WHERE id_pregunta_personalizada = (v_pregunta->>'id_pregunta_personalizada')::BIGINT;
            END IF;
        END LOOP;
    ELSE
        v_mensaje := 'Error en la validación de datos';
    END IF;

    RETURN QUERY SELECT v_estatus, v_mensaje, v_errores;
END;
$$;