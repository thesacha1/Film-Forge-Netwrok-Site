#!/usr/bin/env bash

# Dump Autoloader
#composer dump-autoload;

# Get current app public dir
DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )";
APP_PATH="$(dirname "$DIR")/";

# Remove content of cache
sudo rm -rf ${APP_PATH}var/cache/*;

# Remove installed assets
sudo rm -rf ${APP_PATH}web/css/ ${APP_PATH}web/js/;

# Set permissions
sudo chmod -R 777 ${APP_PATH}var/cache/ ${APP_PATH}var/sessions/ ${APP_PATH}var/logs/;

sudo ${APP_PATH}bin/console avanzu:admin:initialize;

# Install assets
sudo ${APP_PATH}bin/console assets:install;
sudo ${APP_PATH}bin/console install:assets;
sudo ${APP_PATH}bin/console assetic:dump --env=dev;

sudo ${APP_PATH}bin/console avanzu:admin:fetch-vendor

# bower install --allow-root;

# Clear and Warmup cache
sudo ${APP_PATH}bin/console cache:clear --env=dev;
sudo ${APP_PATH}bin/console cache:warmup --env=dev;

# Set permissions
chown -R ubuntu:www-data ${APP_PATH}var/cache/ ${APP_PATH}var/sessions/ ${APP_PATH}var/logs/;
chmod -R 777 ${APP_PATH}var/cache/ ${APP_PATH}var/sessions/ ${APP_PATH}var/logs/;

chown -R ubuntu:www-data ${APP_PATH}app/Resources/*;
chmod 777 -R ${APP_PATH}app/Resources/*;