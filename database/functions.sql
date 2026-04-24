DELIMITER $$

CREATE PROCEDURE guardar_usuario(
	IN p_id_usuario INT(11),
    IN p_id_sucursal INT(11),
    IN p_id_rol INT(11),
    IN p_nombres VARCHAR(150),
    IN p_apellido_p VARCHAR(150),
    IN p_apellido_m VARCHAR(150),
    IN p_correo VARCHAR(150),
    IN p_fecha_nacimiento VARCHAR(150),
    IN p_clave VARCHAR(255)
)
BEGIN
	DECLARE v_status INT DEFAULT 1;
    DECLARE v_message VARCHAR(255) DEFAULT "Datos guardados correctamente.";
    
    IF p_id_sucursal IS null OR p_id_sucursal = 0 THEN
    	set v_status = 0;
        set v_message = "La sucursal es obligatoria.";
    ELSEIF NOT EXISTS(SELECT 1 FROM sucursales WHERE id_sucursal = p_id_sucursal AND activo = 1) THEN
    	set v_status = 0;
        set v_message = "La sucursal no existe.";
    END IF;
    
    IF v_status = 1 THEN
    	IF p_id_rol IS null OR p_id_rol = 0 THEN
            set v_status = 0;
            set v_message = "El rol es obligatorio.";
        ELSEIF NOT EXISTS(SELECT 1 FROM roles WHERE id_rol = p_id_rol AND activo = 1) THEN
            set v_status = 0;
            set v_message = "El rol no existe.";
    	END IF;
    END IF;
    
    IF v_status = 1 THEN
    	IF p_nombres IS null OR p_nombres = "" THEN
            set v_status = 0;
            set v_message = "El nombre es obligatorio.";
    END IF;
    
    IF v_status = 1 THEN
    	IF p_apellido_m IS null OR TRIM(p_apellido_m) = "" THEN
            set v_status = 0;
            set v_message = "El primer apellido es obligatorio.";
    END IF;
	
    IF v_status = 1 THEN
    	IF p_correo IS null OR TRIM(p_correo) = "" THEN
            set v_status = 0;
            set v_message = "El correo es obligatorio.";
        ELSEIF EXISTS(SELECT 1 FROM usuarios WHERE id_usuario <> p_id_usuario AND correo = p_correo AND activo = 1) THEN
        	set v_status = 0;
            set v_message = "El correo ya ha sido registrado en otro usuario.";
    END IF;
    IF v_status = 1 THEN
    	IF p_fecha_nacimiento IS null OR TRIM(p_fecha_nacimiento) = "" THEN
            set v_status = 0;
            set v_message = "La fecha de nacimiento es obligatorio.";
    END IF;
	
    IF v_status = 1 THEN

        -- INSERT
        IF p_id_usuario IS NULL OR p_id_usuario = 0 THEN

            INSERT INTO usuarios(
                id_sucursal,
                id_rol,
                nombres,
                apellido_p,
                apellido_m,
                correo,
                telefono,
                fecha_nacimiento,
                clave
            )
            VALUES(
                p_id_sucursal,
                p_id_rol,
                p_nombres,
                p_apellido_p,
                p_apellido_m,
                p_correo,
                p_telefono,
                p_fecha_nacimiento,
                p_clave
            );

        -- UPDATE
        ELSEIF EXISTS (
            SELECT 1
            FROM usuarios
            WHERE id_usuario = p_id_usuario
            AND activo = 1
        ) THEN

            UPDATE usuarios
            SET
                id_sucursal = p_id_sucursal,
                id_rol = p_id_rol,
                nombres = p_nombres,
                apellido_p = p_apellido_p,
                apellido_m = p_apellido_m,
                correo = p_correo,
                telefono = p_telefono,
                fecha_nacimiento = p_fecha_nacimiento
            WHERE id_usuario = p_id_usuario
            AND activo = 1;

        -- ERROR
        ELSE

            SET v_status = 0;
            SET v_message = 'El usuario no existe.';

        END IF;

    END IF;
END$$

DELIMITER;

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
