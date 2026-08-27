build: 
	docker compose build

up: \
	stop \
	docker-up \

stop:
	docker compose stop

docker-up:
	docker compose up -d --build --remove-orphans

composer-install:
	docker compose run --rm php composer install

migration:
	docker compose run --rm php php yii migrate

migrate-down:
	docker compose run --rm php php yii migrate/down

rbac-migration:
	docker compose run --rm php php yii migrate --migrationPath=@yii/rbac/migrations

rbac-init:
	docker compose run --rm php php yii rbac/init