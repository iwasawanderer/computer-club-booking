# Система бронирования мест в компьютерном клубе

Учебное веб-приложение на PHP и MySQL для бронирования компьютеров по часовым слотам.

## Запуск

В PowerShell из папки проекта:

```powershell
Copy-Item .env.example .env
docker compose up -d --build --wait
docker compose ps
```

Команда копирования нужна при первом запуске. Файл `.env` содержит параметры локальной базы. Схема и демонстрационные компьютеры загружаются при создании тома MySQL.

Откройте [http://localhost:8085/](http://localhost:8085/). Для остановки контейнеров используйте `docker compose stop`.

## Учётные записи

Посетитель регистрируется через меню сайта. Администратора создают из терминала PowerShell, когда контейнеры запущены:

```powershell
$adminEmail = Read-Host 'Email администратора'
$adminSecret = Read-Host 'Пароль администратора' -AsSecureString
$adminPassword = [PSCredential]::new('admin', $adminSecret).GetNetworkCredential().Password
$OutputEncoding = [System.Text.UTF8Encoding]::new($false)
try {
    @{ email = $adminEmail; password = $adminPassword } | ConvertTo-Json -Compress |
        docker compose exec -T web php /var/www/html/bin/create-admin.php
} finally {
    Remove-Variable adminPassword,adminSecret
}
```

После входа в аккаунт администратора откройте «Администрирование». В панели можно выбрать дату расписания, отменить будущую бронь и закрыть или открыть ПК для новых записей. Закрытие ПК сохраняет ранее созданные брони в расписании.

## Бронирование

Разделы «Бронирование» и «Мои брони» доступны в аккаунте посетителя. Откройте «Бронирование», выберите дату и время и нажмите «Показать места». Бронь длится час. Клуб открыт с 10:00 до 22:00 по Москве.

На схеме клуба в зоне «Стандарт» два ряда по четыре места, в VIP один ряд на пять мест. Нажмите на свободный ПК, проверьте параметры и подтвердите бронь. Запись появится в разделе «Мои брони». Ограничение в MySQL защищает один ПК и час от повторной брони.

Свою бронь можно отменить до начала выбранного часа в разделе «Мои брони». Отменённая запись остаётся в истории, а место снова доступно для бронирования.

Если база была создана на ранней версии проекта, обновите список ПК из PowerShell. Команда добавит недостающие места и обновит номера компьютеров с сохранением связанных броней.

```powershell
$OutputEncoding = [System.Text.UTF8Encoding]::new($false)
Get-Content -Raw -Encoding UTF8 database/seed.sql |
    docker compose exec -T db sh -c 'export MYSQL_PWD=$MYSQL_PASSWORD; exec mysql --default-character-set=utf8mb4 -u$MYSQL_USER $MYSQL_DATABASE'
```

## Структура

- `public/` — точка входа приложения и стили.
- `app/Controllers/` — обработка запросов и выбор представления.
- `app/Models/` — запросы к базе данных.
- `app/Views/` — HTML-шаблоны.
- `bin/` — команды обслуживания.
- `database/` — схема MySQL и демонстрационные данные.
