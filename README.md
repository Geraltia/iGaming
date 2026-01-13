# User Registration Service

REST API сервис для регистрации пользователей с хранением данных в Redis и автоматической очисткой устаревших записей.

## Стек технологий

- **Laravel 11** (PHP 8.4)
- **Redis** - основное хранилище данных
- **PostgreSQL 16** - для миграций и вспомогательных данных
- **Docker + Docker Compose**
- **Nginx**


## Быстрый старт

```bash
# Запустить контейнеры
docker compose up -d

# Настроить окружение (если .env отсутствует)
cp .env.example .env
docker compose exec app php artisan key:generate

# Запустить миграции
docker compose exec app php artisan migrate

# Создать symlink для аватаров
docker compose exec app php artisan storage:link
```

Сервис доступен по адресу: **http://localhost:8000**


## API Endpoints

### Регистрация пользователя

```http
POST /api/register
Content-Type: multipart/form-data

nickname: string (обязательно)
avatar: file (опционально)
```

**Успешный ответ (201):**
```json
{
  "success": true,
  "message": "Пользователь успешно зарегистрирован",
  "data": {
    "id": 1,
    "nickname": "john_doe",
    "avatar": "/storage/avatars/abc123.jpg",
    "created_at": "2026-01-13T10:30:00+00:00"
  }
}
```

**Ошибка валидации (422):**
```json
{
  "success": false,
  "message": "Ошибка валидации",
  "errors": {
    "nickname": ["Этот никнейм уже занят"]
  }
}
```

**Rate limit (429):**
```json
{
  "message": "Too Many Attempts."
}
```

### Список пользователей

```http
GET /users
```

Возвращает HTML страницу со списком всех зарегистрированных пользователей.

## Автоматическая очистка данных

Job `CleanupOldUsers` удаляет пользователей старше N минут (настраивается в `.env`).

**Конфигурация:**
```env
CLEANUP_USERS_OLDER_THAN_MINUTES=60  # Удалять пользователей старше 60 минут
```

**Расписание:** каждые 10 минут

**Запуск scheduler:**
```bash
# В контейнере (для разработки)
docker compose exec app php artisan schedule:work

# Для продакшена добавить в crontab:
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

**Ручной запуск:**
```bash
docker compose exec app php artisan cleanup:old-users
```

## Тестирование

Покрытие тестами: **10 тестов**, все проходят.

```bash
# Запустить все тесты
docker compose exec app php artisan test

# Конкретная группа
docker compose exec app php artisan test --filter=UserRegistrationTest
```

**Тестируются:**
- Регистрация с nickname
- Регистрация с avatar
- Уникальность nickname
- Валидация полей
- Rate limiting
- Отображение списка пользователей
- Очистка устаревших данных

## Code Quality

Применён **PHP CS Fixer** с правилами PSR-12.

```bash
# Проверить код
docker compose exec app composer cs-check

# Исправить автоматически
docker compose exec app composer cs-fix
```





