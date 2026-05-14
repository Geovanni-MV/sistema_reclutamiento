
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
    errores JSONB -- Cambiado a JSONB para retornar [{pregunta: n, errores: []}]
)
LANGUAGE plpgsql
AS $$
DECLARE
    v_errores_final JSONB := '[]'::JSONB;
    v_errores_pregunta TEXT[];
    v_mensaje TEXT := 'Proceso completado';
    v_estatus BOOLEAN := TRUE;
    v_pregunta JSONB;
    v_item_opcion JSONB;
    v_indice_pregunta INT := 0;
BEGIN
    -- 1. Validaciones Iniciales
    IF p_id_empresa = 0 OR p_id_empresa IS NULL THEN
        v_errores_final := v_errores_final || jsonb_build_object('error', 'El id de la empresa es requerido');
        RETURN QUERY SELECT FALSE, 'Error de parámetros', v_errores_final;
        RETURN;
    END IF;
    
    IF array_length(p_preguntas, 1) IS NULL OR array_length(p_preguntas, 1) = 0 THEN
        v_errores_final := v_errores_final || jsonb_build_object('error', 'No se recibieron datos de preguntas');
        RETURN QUERY SELECT FALSE, 'Error de parámetros', v_errores_final;
        RETURN;
    END IF;

    -- 2. Procesamiento y Validación de cada pregunta
    FOREACH v_pregunta IN ARRAY p_preguntas LOOP
        v_indice_pregunta := v_indice_pregunta + 1;
        v_errores_pregunta := '{}'; -- Reiniciar lista de errores para la pregunta actual

        -- Validar título
        IF NOT (v_pregunta ? 'titulo_pregunta')
           OR NULLIF(TRIM(v_pregunta->>'titulo_pregunta'), '') IS NULL THEN
            v_errores_pregunta := array_append(v_errores_pregunta, 'El título de la pregunta es requerido');
        END IF;

        -- Validar tipo de respuesta e hijos
        IF NOT (v_pregunta ? 'id_tipo_respuesta')
           OR NULLIF(TRIM(v_pregunta->>'id_tipo_respuesta'), '') IS NULL
           OR (v_pregunta->>'id_tipo_respuesta')::INT = 0 THEN
            v_errores_pregunta := array_append(v_errores_pregunta, 'El tipo de respuesta es requerido');
        ELSE
            -- Validar opciones para tipos 5, 6, 7
            IF (v_pregunta->>'id_tipo_respuesta')::INT IN (5, 6, 7) THEN
                IF NOT (v_pregunta ? 'opciones_respuesta')
                   OR jsonb_typeof(v_pregunta->'opciones_respuesta') <> 'array'
                   OR jsonb_array_length(v_pregunta->'opciones_respuesta') = 0 THEN
                    v_errores_pregunta := array_append(v_errores_pregunta, 'Las opciones de respuesta son requeridas para este tipo');
                ELSE
                    -- Validar cada opción dentro del array
                    FOR v_item_opcion IN SELECT jsonb_array_elements(v_pregunta->'opciones_respuesta') LOOP
                        IF NULLIF(TRIM(v_item_opcion->>'valor'), '') IS NULL OR NULLIF(TRIM(v_item_opcion->>'texto'), '') IS NULL THEN
                            v_errores_pregunta := array_append(v_errores_pregunta, 'Cada opción debe tener valor y texto');
                            EXIT; -- Salir del loop de opciones si ya encontramos un error
                        END IF;
                    END LOOP;
                END IF;
            END IF;
        END IF;

        -- Si la pregunta actual tiene errores, los acumulamos en el JSON final
        IF array_length(v_errores_pregunta, 1) > 0 THEN
            v_estatus := FALSE;
            v_errores_final := v_errores_final || jsonb_build_object(
                'pregunta', v_indice_pregunta,
                'id_pregunta', v_pregunta->>'id_pregunta_personalizada',
                'errores', v_errores_pregunta
            );
        END IF;
    END LOOP;

    -- 3. Inserción o Actualización (Solo si v_estatus sigue siendo TRUE)
    IF v_estatus THEN
        FOREACH v_pregunta IN ARRAY p_preguntas LOOP
            IF v_pregunta->>'id_pregunta_personalizada' IS NULL OR v_pregunta->>'id_pregunta_personalizada' = '0' THEN
                INSERT INTO reclutamiento.preguntas_personalizadas_empresas(
                    id_empresa, orden, titulo_pregunta, descripcion, id_tipo_respuesta, 
                    placeholder, condicional, valor_esperado_condicional, 
                    respuesta_requerida, opciones_respuesta
                )
                VALUES (
                    p_id_empresa,
                    COALESCE(
				        (v_pregunta->>'orden')::INT, 
				        (SELECT COALESCE(MAX(orden), 0) + 1 
				         FROM reclutamiento.preguntas_personalizadas_empresas 
				         WHERE id_empresa = p_id_empresa)
				    ),
                    v_pregunta->>'titulo_pregunta',
                    v_pregunta->>'descripcion',
                    (v_pregunta->>'id_tipo_respuesta')::INT,
                    v_pregunta->>'placeholder',
                    (v_pregunta->>'condicional')::INT,
                    v_pregunta->>'valor_esperado_condicional',
                    COALESCE((v_pregunta->>'respuesta_requerida')::BOOLEAN, FALSE),
                    v_pregunta->'opciones_respuesta'
                );
            ELSE
                UPDATE reclutamiento.preguntas_personalizadas_empresas
                SET
                    titulo_pregunta = v_pregunta->>'titulo_pregunta',
                    descripcion = v_pregunta->>'descripcion',
                    id_tipo_respuesta = (v_pregunta->>'id_tipo_respuesta')::INT,
                    placeholder = v_pregunta->>'placeholder',
                    condicional = (v_pregunta->>'condicional')::INT,
                    valor_esperado_condicional = v_pregunta->>'valor_esperado_condicional',
                    respuesta_requerida = COALESCE((v_pregunta->>'respuesta_requerida')::BOOLEAN, FALSE),
                    opciones_respuesta = v_pregunta->'opciones_respuesta',
                    fecha_actualizacion = NOW()
                WHERE id_pregunta_personalizada = (v_pregunta->>'id_pregunta_personalizada')::INT
                  AND id_empresa = p_id_empresa;
            END IF;
        END LOOP;
    ELSE
        v_mensaje := 'Error en la validación de datos';
    END IF;

    RETURN QUERY SELECT v_estatus, v_mensaje, v_errores_final;
END;
$$;




CREATE OR REPLACE FUNCTION reclutamiento.registrar_actualizar_vacante(
	p_id_vacante INT DEFAULT 0,
	p_id_empresa INT DEFAULT 0, --Obligatorio
	p_nombre_vacante VARCHAR(150) DEFAULT '', -- Obligatorio
	p_descripcion TEXT DEFAULT '', -- Opcional
	p_dias_entrevista VARCHAR(150) DEFAULT '', -- Obligatorio
	p_horario_entrevista VARCHAR(150) DEFAULT '', -- Obligatorio
	p_ubicacion_municipio VARCHAR(150) DEFAULT '', -- Obligatorio
	p_ubicacion_colonia VARCHAR(150) DEFAULT '', -- Obligatorio
	p_referencia_ubicacion VARCHAR(150) DEFAULT '', -- Opcional
	p_direccion TEXT DEFAULT '', --Obligatorio
	p_id_modalidad INT DEFAULT 0, --Obligatoio
	p_id_tipo_jornada INT DEFAULT 0, --Obligatorio
	p_id_tipo_turno INT DEFAULT 0,  --Obligatorio
	--Almenos un turno debe estar activo
	p_tiene_turno_matutino SMALLINT DEFAULT 0,
	p_horario_matutino VARCHAR(150) DEFAULT '', --Obligatorios si tiene_turno_matutino esta activo
	p_comentario_extra_horario_matutino TEXT DEFAULT '',
	
	p_tiene_turno_vespertino SMALLINT DEFAULT 0,
	p_horario_vespertino VARCHAR(150) DEFAULT '', --Obligatorios si tiene_turno_vespertino esta activo
	p_comentario_extra_horario_vespertino TEXT DEFAULT '',
	
	p_tiene_turno_nocturno SMALLINT DEFAULT 0,
	p_horario_nocturno VARCHAR(150) DEFAULT '', --Obligatorios si tiene_turno_nocturno esta activo
	p_comentario_extra_horario_nocturno TEXT DEFAULT '',  --Obligatorios si tiene_turno_nocturno esta activo
	
	p_dias_jornada VARCHAR(150) DEFAULT '', --Obligatorio
	p_sueldo_semanal NUMERIC(10, 2) DEFAULT 0, --Obligatorio
	p_sueldo_quincenal NUMERIC(10, 2) DEFAULT 0, -- Obligatorio
	p_sueldo_mensual NUMERIC(10, 2) DEFAULT 0, --Obligatorio
	p_numero_vacantes_disponibles INT DEFAULT 0,  --Obligatorio
	p_edad_minima INT DEFAULT 0,  --Opcional
	p_edad_maxima INT DEFAULT 0,	--Opcional
	p_id_genero_admitido INT DEFAULT 0,	--Opcional
	p_id_escolaridad_min INT DEFAULT 0,	--Opcional
	p_id_escolaridad_max INT DEFAULT 0,	--Opcional
	p_requiere_carta_laboral SMALLINT DEFAULT 0,	--Opcional
	p_requiere_carta_recomendacion SMALLINT DEFAULT 0,	--Opcional
	p_requiere_rfc SMALLINT DEFAULT 0,	--Opcional
	p_requiere_nss SMALLINT DEFAULT 0	--Opcional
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
	--Validaciones
	IF p_id_empresa = 0 THEN
		v_errores := array_append(v_errores, 'No se asigno a ninguna empresa');
	END IF;
	
	IF TRIM(p_nombre_vacante) = '' THEN
		v_errores := array_append(v_errores, 'El nombre de la vacante es requerida');
	END IF;
	
	IF TRIM(p_dias_entrevista) = '' THEN
		v_errores := array_append(v_errores, 'Los dias de entrevista son requeridas');
	END IF;
	
	IF TRIM(p_horario_entrevista) = '' THEN
		v_errores := array_append(v_errores, 'El horario de entrevista es requerida');
	END IF;
	
	IF TRIM(p_ubicacion_municipio) = '' THEN
		v_errores := array_append(v_errores, 'La ubicación del municipio es requerida');
	END IF;
	
	IF TRIM(p_ubicacion_colonia) = '' THEN
		v_errores := array_append(v_errores, 'La ubicación de la colonia es requerida');
	END IF;
	
	IF TRIM(p_direccion) = '' THEN
		v_errores := array_append(v_errores, 'La dirección es requerida');
	END IF;
	
	IF p_id_modalidad = 0 THEN
		v_errores := array_append(v_errores, 'El tipo de modalidad es requerida');
	END IF;
	
	IF p_id_tipo_jornada = 0 THEN
		v_errores := array_append(v_errores, 'El tipo de jornada es requerida');
	END IF;

	IF p_id_tipo_turno = 0 THEN
	    v_errores := array_append(v_errores, 'El tipo de turno es requerido');
	END IF;

	IF p_tiene_turno_matutino = 0 AND p_tiene_turno_vespertino = 0 AND p_tiene_turno_nocturno = 0 THEN
		v_errores := array_append(v_errores, 'Almenos un turno debe estar activo');
	END IF;

	IF p_tiene_turno_matutino <> 0 THEN
		IF p_horario_matutino = '' THEN
			v_errores := array_append(v_errores, 'El horario del turno matutino es obligatorio');
		END IF;
	END IF;

	IF p_tiene_turno_vespertino <> 0 THEN
		IF p_horario_vespertino = '' THEN
			v_errores := array_append(v_errores, 'El horario del turno vespertino es obligatorio');
		END IF;
	END IF;
	
	IF p_tiene_turno_nocturno <> 0 THEN
		IF p_horario_nocturno = '' THEN
			v_errores := array_append(v_errores, 'El horario del turno nocturno es obligatorio');
		END IF;
	END IF;
	
	IF TRIM(p_dias_jornada) = '' THEN
		v_errores := array_append(v_errores, 'Los días de la jornada es requerida');
	END IF;
	
	IF p_sueldo_semanal = 0 THEN
		v_errores := array_append(v_errores, 'El sueldo semanal es requerida');
	END IF;
	
	IF p_sueldo_quincenal = 0 THEN
		v_errores := array_append(v_errores, 'El sueldo quincenal es requerida');
	END IF;
	
	IF p_sueldo_mensual = 0 THEN
		v_errores := array_append(v_errores, 'El sueldo mensual es requerida');
	END IF;
	
	IF p_numero_vacantes_disponibles = 0 THEN
		v_errores := array_append(v_errores, 'El número de vacantes disponibles es requerida');
	END IF;

	-- SI HAY ERRORES
	IF coalesce(array_length(v_errores, 1), 0) > 0 THEN
		v_mensaje := 'No fue posible guardar los datos.';
		RETURN QUERY SELECT false, v_mensaje, v_errores;
		RETURN;
	END IF;

	IF p_id_vacante = 0 THEN
		INSERT INTO reclutamiento.vacantes(
			id_empresa,
			nombre_vacante,
			descripcion,
			dias_entrevista,
			horario_entrevista,
			ubicacion_municipio,
			ubicacion_colonia,
			referencia_ubicacion,
			direccion,
			id_modalidad,
			id_tipo_jornada,
			id_tipo_turno,
			tiene_turno_matutino,
			horario_matutino,
			comentario_extra_horario_matutino,
			tiene_turno_vespertino,
			horario_vespertino,
			comentario_extra_horario_vespertino,
			tiene_turno_nocturno,
			horario_nocturno,
			comentario_extra_horario_nocturno,
			dias_jornada,
			sueldo_semanal,
			sueldo_quincenal,
			sueldo_mensual,
			numero_vacantes_disponibles,
			edad_minima,
			edad_maxima,
			id_genero_admitido,
			id_escolaridad_min,
			id_escolaridad_max,
			requiere_carta_laboral,
			requiere_carta_recomendacion,
			requiere_rfc,
			requiere_nss
		)VALUES(
			p_id_empresa,
			TRIM(p_nombre_vacante),
			TRIM(p_descripcion),
			TRIM(p_dias_entrevista),
			TRIM(p_horario_entrevista),
			TRIM(p_ubicacion_municipio),
			TRIM(p_ubicacion_colonia),
			TRIM(p_referencia_ubicacion),
			TRIM(p_direccion),
			p_id_modalidad,
			p_id_tipo_jornada,
			p_id_tipo_turno,
			p_tiene_turno_matutino,
			p_horario_matutino,
			p_comentario_extra_horario_matutino,
			p_tiene_turno_vespertino,
			p_horario_vespertino,
			p_comentario_extra_horario_vespertino,
			p_tiene_turno_nocturno,
			p_horario_nocturno,
			p_comentario_extra_horario_nocturno,
			TRIM(p_dias_jornada),
			p_sueldo_semanal,
			p_sueldo_quincenal,
			p_sueldo_mensual,
			p_numero_vacantes_disponibles,
			p_edad_minima,
			p_edad_maxima,
			p_id_genero_admitido,
			p_id_escolaridad_min,
			p_id_escolaridad_max,
			p_requiere_carta_laboral,
			p_requiere_carta_recomendacion,
			p_requiere_rfc,
			p_requiere_nss
		);
		RETURN QUERY 
		SELECT true, 'Vacante registrada con éxito.', ARRAY[]::text[];
		
	ELSE
		IF EXISTS(SELECT 1 FROM reclutamiento.vacantes WHERE id_vacante = p_id_vacante AND activo = 1) THEN
			UPDATE reclutamiento.vacantes
				SET
				id_empresa = p_id_empresa,
				nombre_vacante = TRIM(p_nombre_vacante),
				descripcion = TRIM(p_descripcion),
				dias_entrevista = TRIM(p_dias_entrevista),
				horario_entrevista = TRIM(p_horario_entrevista),
				ubicacion_municipio = TRIM(p_ubicacion_municipio),
				ubicacion_colonia = TRIM(p_ubicacion_colonia),
				referencia_ubicacion = TRIM(p_referencia_ubicacion),
				direccion = TRIM(p_direccion),
				id_modalidad = p_id_modalidad,
				id_tipo_jornada = p_id_tipo_jornada,
				id_tipo_turno = p_id_tipo_turno,
				tiene_turno_matutino = p_tiene_turno_matutino,
				horario_matutino = p_horario_matutino,
				comentario_extra_horario_matutino = p_comentario_extra_horario_matutino,
				tiene_turno_vespertino = p_tiene_turno_vespertino,
				horario_vespertino = p_horario_vespertino,
				comentario_extra_horario_vespertino = p_comentario_extra_horario_vespertino,
				tiene_turno_nocturno = p_tiene_turno_nocturno,
				horario_nocturno = p_horario_nocturno,
				comentario_extra_horario_nocturno = p_comentario_extra_horario_nocturno,
				dias_jornada = TRIM(p_dias_jornada),
				sueldo_semanal = p_sueldo_semanal,
				sueldo_quincenal = p_sueldo_quincenal,
				sueldo_mensual = p_sueldo_mensual,
				numero_vacantes_disponibles = p_numero_vacantes_disponibles,
				edad_minima = p_edad_minima,
				edad_maxima = p_edad_maxima,
				id_genero_admitido = p_id_genero_admitido,
				id_escolaridad_min = p_id_escolaridad_min,
				id_escolaridad_max = p_id_escolaridad_max,
				requiere_carta_laboral = p_requiere_carta_laboral,
				requiere_carta_recomendacion = p_requiere_carta_recomendacion,
				requiere_rfc = p_requiere_rfc,
				requiere_nss = p_requiere_nss,
				fecha_actualizacion = NOW()
			WHERE id_vacante = p_id_vacante AND activo = 1;
			RETURN QUERY SELECT true, 'Vacante actualizada con éxito.', ARRAY[]::TEXT[];
		ELSE
			v_mensaje := 'No fue posible guardar los datos.';
			v_errores := array_append(v_errores, 'La vacante no fue encontrada.');

			RETURN QUERY SELECT false, v_mensaje, v_errores;
		END IF;
	END IF;

END;
$$;

/*
Consulta los datos correspondientes de vacantes para el registro del candidato
*/

CREATE OR REPLACE FUNCTION reclutamiento.datos_vacante_candidato(
	p_id_empresa INT DEFAULT 0,
	p_id_vacante INT DEFAULT 0,
	p_id_estatus_vacante INT DEFAULT 0
)
RETURNS TABLE(
	nombre_vacante VARCHAR(150),
	descripcion TEXT,
	dias_entrevista VARCHAR(150),
	horario_entrevista VARCHAR(150),
	ubicacion_municipio VARCHAR(150),
	ubicacion_colonia VARCHAR(150),
	referencia_ubicacion VARCHAR(150),
	direccion TEXT,
	nombre_modalidad VARCHAR(150),
	nombre_tipo_jornada VARCHAR(150),
	nombre_tipo_turno VARCHAR(150),
	tiene_turno_matutino SMALLINT,
	horario_matutino VARCHAR(150),
	tiene_turno_vespertino SMALLINT,
	horario_vespertino VARCHAR(150),
	tiene_turno_nocturno SMALLINT,
	horario_nocturno VARCHAR(150),
	dias_jornada VARCHAR(150),
	sueldo_semanal NUMERIC(10, 2)
)
LANGUAGE plpgsql
AS $$
BEGIN
	RETURN QUERY 
		SELECT 
			rv.nombre_vacante,
			rv.descripcion,
			rv.dias_entrevista,
			rv.horario_entrevista,
			rv.ubicacion_municipio,
			rv.ubicacion_colonia,
			rv.referencia_ubicacion,
			rv.direccion,
			cm.nombre_modalidad,
			ctj.nombre_tipo_jornada,
			ctt.nombre_tipo_turno,
			rv.tiene_turno_matutino,
			rv.horario_matutino,
			rv.tiene_turno_vespertino,
			rv.horario_vespertino,
			rv.tiene_turno_nocturno,
			rv.horario_nocturno,
			rv.dias_jornada,
			rv.sueldo_semanal
		from reclutamiento.vacantes AS rv
			inner join catalogos.modalidades as cm on rv.id_modalidad = cm.id_modalidad
			inner join catalogos.tipos_jornada as ctj on rv.id_tipo_jornada = ctj.id_tipo_jornada
			inner join catalogos.tipos_turno as ctt on rv.id_tipo_turno = ctt.id_tipo_turno
		WHERE rv.id_empresa = p_id_empresa AND rv.id_vacante = p_id_vacante AND rv.activo = 1 AND rv.id_estatus_vacante = p_id_estatus_vacante;
END;
$$