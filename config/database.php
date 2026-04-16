<?php

return [
    'driver' => 'pgsql', // mysql | pgsql | sqlite

    'host' => 'localhost',
    'port' => 5432,

    'database' => 'reclutamiento',
    'username' => 'postgres',
    'password' => 'demo',

    'charset' => 'utf8',
    'schema' => ['seguridad', 'reclutamiento', 'catalogos', 'public']
];

?>