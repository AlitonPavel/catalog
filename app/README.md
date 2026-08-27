# Тестовое задание для компании ИнфоТек

## Миграции

1. Создание миграции
    `docker compose run --rm php php yii migrate/create <имя миграции>` 
2. Запуск миграции на выполнение
    `docker compose run --rm php php yii migrate`
 
## Создание сущности
    `docker compose run --rm php php yii gii/model --tableName=<название таблицы> --modelClass=<название класса>`

## Генерация CRUD для сущности
    `docker compose run --rm php yii gii/crud --modelClass="<класс модели>" --controllerClass="<класс контроллера>" --searchModelClass="<класс фильтрации>"`
