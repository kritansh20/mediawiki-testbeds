FROM php:8.3-apache-bookworm

ARG VARIANT=clean

RUN apt-get update \
	&& apt-get install -y --no-install-recommends libicu-dev imagemagick diffutils patch \
	&& docker-php-ext-install -j"$(nproc)" intl calendar \
	&& pecl install apcu \
	&& docker-php-ext-enable apcu \
	&& apt-get purge -y libicu-dev \
	&& apt-get install -y --no-install-recommends libicu72 \
	&& rm -rf /var/lib/apt/lists/* /tmp/pear

RUN { \
		echo 'memory_limit = 256M'; \
		echo 'upload_max_filesize = 20M'; \
		echo 'post_max_size = 24M'; \
		echo 'apc.enable_cli = 1'; \
		echo 'apc.shm_size = 64M'; \
	} > "$PHP_INI_DIR/conf.d/10-mediawiki.ini" \
	&& { \
		echo '<IfModule mpm_prefork_module>'; \
		echo '	StartServers 2'; \
		echo '	MinSpareServers 1'; \
		echo '	MaxSpareServers 3'; \
		echo '	MaxRequestWorkers 8'; \
		echo '	MaxConnectionsPerChild 500'; \
		echo '</IfModule>'; \
	} > /etc/apache2/mods-available/mpm_prefork.conf \
	&& { \
		echo 'RewriteEngine On'; \
		echo 'RewriteRule ^/?wiki(/.*)?$ %{DOCUMENT_ROOT}/w/index.php [L]'; \
		echo 'RewriteRule ^/*$ %{DOCUMENT_ROOT}/w/index.php [L]'; \
	} > /etc/apache2/conf-available/mw-root.conf \
	&& a2enmod rewrite \
	&& a2enconf mw-root

COPY core /var/www/html/w
COPY docker/LocalSettings.php /var/www/html/w/LocalSettings.php
COPY patches /tmp/patches
COPY state /tmp/state
COPY docker/entrypoint.sh /usr/local/bin/mw-entrypoint

WORKDIR /var/www/html/w

RUN set -eu; \
	case "$VARIANT" in \
		clean) state=clean; bugs=no; faults=no ;; \
		bugged) state=bugged; bugs=yes; faults=no ;; \
		envfail) state=envfail; bugs=no; faults=yes ;; \
		combined) state=bugged; bugs=yes; faults=yes ;; \
		*) echo "unknown VARIANT: $VARIANT" >&2; exit 1 ;; \
	esac; \
	if [ "$bugs" = yes ]; then patch -p1 < /tmp/patches/product-bugs.patch; fi; \
	mkdir -p cache/sqlite images; \
	cp /tmp/state/"$state"/*.sqlite cache/sqlite/; \
	chown -R www-data:www-data cache; \
	if [ "$faults" = yes ]; then \
		echo 'max_input_vars = 30' > "$PHP_INI_DIR/conf.d/99-limits.ini"; \
		chown -R root:root images; chmod -R 555 images; \
	else \
		chown -R www-data:www-data images; \
	fi; \
	rm -rf /tmp/patches /tmp/state; \
	su -s /bin/sh www-data -c 'php maintenance/run.php rebuildLocalisationCache --lang=en --force' \
		|| echo 'localisation cache not prebuilt; the first request builds it'; \
	chmod +x /usr/local/bin/mw-entrypoint

ENV VARIANT=${VARIANT}

CMD ["mw-entrypoint"]
