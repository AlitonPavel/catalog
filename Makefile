build: 
	docker compose build

up: \
	stop \
	docker-up \

stop:
	docker compose stop

docker-up:
	docker compose up -d --build --remove-orphans
