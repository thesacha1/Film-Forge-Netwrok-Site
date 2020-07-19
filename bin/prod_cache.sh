#!/usr/bin/env bash

# Dump Autoloader
composer dump-autoload;

# Get current app public dir
DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )";
APP_PATH="$(dirname "$DIR")/";

# Remove content of cache
rm -rf ${APP_PATH}var/cache/*;

# Remove installed assets
rm -rf ${APP_PATH}web/css/ web/js/;

# Set permissions
chmod -R 777 ${APP_PATH}var/cache/ ${APP_PATH}var/sessions/ ${APP_PATH}var/logs/;

# Install assets
${APP_PATH}bin/console assets:install;
${APP_PATH}bin/console install:assets --env=prod;
${APP_PATH}bin/console assetic:dump --env=prod;

bower install --allow-root;

# Clear and Warmup cache
${APP_PATH}bin/console cache:clear --env=prod;
${APP_PATH}bin/console cache:warmup --env=prod;

# Set permissions
chown -R ubuntu:www-data ${APP_PATH}var/cache/ ${APP_PATH}var/sessions/ ${APP_PATH}var/logs/;
chmod -R 777 ${APP_PATH}var/cache/ ${APP_PATH}var/sessions/ ${APP_PATH}var/logs/;

chown -R ubuntu:www-data ${APP_PATH}app/Resources/*;
chmod 777 -R ${APP_PATH}app/Resources/*;
sudo rm -rf ${APP_PATH}var/sessions/*;

# Set ownership
#chown -R root:root var/sessions/*