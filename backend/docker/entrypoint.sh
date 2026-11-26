#!/bin/sh
set -eu

php /usr/local/bin/piephp-config.php

exec docker-php-entrypoint "$@"
