.PHONY: %

choose:
	@php scripts/make-choice.php

modules-update: composer-update \
				build-tsconfig \
				generate-module-components

composer-update:
	composer update --working-dir=/var/www/html

build-tsconfig:
	php scripts/build-tsconfig.php

generate-module-components:
	node resources/js/scripts/generate-module-components.cjs

git-modules-push:
	php scripts/git-modules-push.php



