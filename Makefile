.PHONY: install brain-games validate lint brain-even

install:
	composer install

brain-games:
	php bin/brain-games

validate:
	composer validate

lint:
	php vendor/bin/phpcs --standard=PSR12 src bin

brain-even:
	php bin/brain-even
