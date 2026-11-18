<?php

// Nous générons la configuration du conteneur sans copier les secrets du poste.
$config = [
    'host' => getenv('DB_HOST'),
    'port' => (int) getenv('DB_PORT'),
    'database' => getenv('DB_NAME'),
    'username' => getenv('DB_USER'),
    'password' => getenv('DB_PASSWORD'),
];

foreach ($config as $value) {
    if ($value === false || $value === '' || $value === 0) {
        throw new RuntimeException('Configuration Docker de la base incomplète.');
    }
}

umask(0077);
$path = '/var/www/html/config.local.json';
if (file_put_contents($path, json_encode($config, JSON_THROW_ON_ERROR)) === false) {
    throw new RuntimeException('Impossible de créer la configuration Docker.');
}
chown($path, 'www-data');
chmod($path, 0600);
