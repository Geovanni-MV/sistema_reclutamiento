/*
Funcion para el registro de Escolaridades
*/

CREATE OR REPLACE FUNCTION catalogos.registrar_actualizar_escolaridad(
    p_id_escolaridad INT DEFAULT 0,
    p_nombre_escolaridad VARCHAR(150) DEFAULT ''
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
    v_mensaje text := 'Pendiente';
BEGIN

    IF(trim(p_nombre_escolaridad)) = '' THEN
        v_errores := array_append(v_errores, 'El nombre de la escolaridad es requerido.');
    END IF;

    IF EXISTS(SELECT 1 FROM catalogos.escolaridades WHERE LOWER(nombre_escolaridad) = LOWER(TRIM(p_nombre_escolaridad)) AND id_escolaridad <> p_id_escolaridad AND activo = 1 ) THEN
        v_errores := array_append(v_errores, 'La escolaridad ya ha sido registrada.');
    END IF;

    -- SI HAY ERRORES
    IF coalesce(array_length(v_errores, 1), 0) > 0 THEN
        v_mensaje := 'No fue posible guardar los datos.';
        RETURN QUERY SELECT false, v_mensaje, v_errores;
        RETURN;
    END IF;

    --INSERT / UPDATE
    IF p_id_escolaridad = 0 THEN 
        INSERT INTO catalogos.escolaridades(nombre_escolaridad)
        VALUES(p_nombre_escolaridad);
        RETURN QUERY SELECT true, 'Escolaridad registrada con éxito.', ARRAY[]::TEXT[];
    ELSE
        IF EXISTS(SELECT 1 FROM catalogos.escolaridades WHERE id_escolaridad = p_id_escolaridad AND activo = 1) THEN
            UPDATE catalogos.escolaridades
                SET
                nombre_escolaridad = p_nombre_escolaridad
            WHERE id_escolaridad = p_id_escolaridad;

            RETURN QUERY SELECT true, 'Escolaridad actualizada con éxito.', ARRAY[]::TEXT[];
        ELSE
            v_mensaje := 'No fue posible guardar los datos.';
            v_errores := array_append(v_errores, 'La escolaridad no fue encontrada.');
            RETURN QUERY SELECT false, v_mensaje, v_errores;
        END IF;
    END IF;
END;
$$;