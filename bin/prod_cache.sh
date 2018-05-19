#!/usr/bin/env bash

# Dump Autoloader
#composer dumpautoload;

# Remove content of cache
rm -rf /var/www/jonupton/matutino-films/var/cache/*;

# Remove installed assets
rm -rf /var/www/jonupton/matutino-films/web/css/ web/js/;

# Set permissions
chmod -R 777 /var/www/jonupton/matutino-films/var/cache/ /var/www/jonupton/matutino-films/var/sessions/ /var/www/jonupton/matutino-films/var/logs/;

# Install assets
/var/www/jonupton/matutino-films/bin/console assets:install;
/var/www/jonupton/matutino-films/bin/console install:assets --env=prod;
/var/www/jonupton/matutino-films/bin/console assetic:dump --env=prod;

bower install --allow-root;

# Clear and Warmup cache
/var/www/jonupton/matutino-films/bin/console cache:clear --env=prod;
/var/www/jonupton/matutino-films/bin/console cache:warmup --env=prod;

# Set permissions
chmod -R 777 /var/www/jonupton/matutino-films/var/cache/ /var/www/jonupton/matutino-films/var/sessions/ /var/www/jonupton/matutino-films/var/logs/;

# Set ownership
#chown -R root:root var/sessions/*