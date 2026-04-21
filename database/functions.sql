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