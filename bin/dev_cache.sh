#!/usr/bin/env bash

# Dump Autoloader
#composer dumpautoload;

# Remove content of cache
sudo rm -rf var/cache/*;

# Remove installed assets
sudo rm -rf web/css/ web/js/;

# Set permissions
sudo chmod -R 777 var/cache/ var/sessions/ var/logs/;

sudo bin/console avanzu:admin:initialize;

# Install assets
sudo bin/console assets:install;
sudo bin/console install:assets;
sudo bin/console assetic:dump --env=dev;

sudo bin/console avanzu:admin:fetch-vendor

bower install --allow-root;

# Clear and Warmup cache
sudo bin/console cache:clear --env=dev;
sudo bin/console cache:warmup --env=dev;

# Set permissions
sudo chmod -R 777 var/cache/ var/sessions/ var/logs/;

# Set ownership
#chown -R root:root var/sessions/*