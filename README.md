# URL Shortener

Сервис коротких ссылок на Laravel + Filament.

## Требования

- PHP 8.3+
- MySQL
- Node.js 18+

## Установка

```bash
composer install
npm install

cp .env.example .env
# по умолчанию БД: MySQL, база short-url, user root без пароля

php artisan key:generate
php artisan migrate --seed
npm run build
```

## Запуск

```bash
php artisan serve
```

Админка: `/admin`  
Логин: `test@example.com` / `password`

## Суть

- Авторизованные пользователи создают короткие ссылки в админке
- Каждый переход по ссылке логируется (IP + дата)
- По каждой ссылке доступна статистика с фильтром по дате и поиском по IP
