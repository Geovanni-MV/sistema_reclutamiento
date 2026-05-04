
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