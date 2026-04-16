<?php

return [

    // Nombre del sistema
    'name' => 'POS Básico',

    // Entorno
    'env' => 'development', // development | production

    // URL base del proyecto
    'url' => 'http://localhost/reclutamiento/public',

    // Zona horaria
    'timezone' => 'America/Mexico_City',

    // Mostrar errores (solo en dev)
    'displayErrorDetails' => true,

    // Configuración CORS
    'cors' => [
        'enabled' => true,
        'allowed_origins' => [
            'http://localhost',
            'http://127.0.0.1'
        ],
        'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        'allowed_headers' => ['Content-Type', 'Authorization'],
    ],

    /*
    // JWT (si decides usar login con token)
    'jwt' => [
        'secret' => 'clave-super-secreta',
        'expire' => 3600 // 1 hora
    ],
    |*/
    // Rutas de recursos (frontend)
    'paths' => [
        'public' => __DIR__ . '/../public',
        'resources' => __DIR__ . '/../resources',
        'storage' => __DIR__ . '/../storage',
        'tickets' => __DIR__ . '/../storage/tickets',
    ],/*,
    
    // Configuración del POS
    'pos' => [
        'currency' => 'MXN',
        'iva' => 0.16,
        'ticket_width' => 58 // mm (impresoras térmicas)
    ]*/
    'global_vars' => [
        'activo' => 1,
        'inactivo' => 0
    ]

];
