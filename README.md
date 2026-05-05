# Task Management API (To-Do List)

Это RESTful API для управления списком задач, созданное на фреймворке **Laravel**. Проект выполнен в качестве тестового задания на позицию Junior PHP Developer.

##  Особенности проекта
* **CRUD операции**: Полная реализация создания, чтения, обновления и удаления задач.
* **Валидация**: Обработка входящих данных (поле `title` обязательно для заполнения).
* **База данных**: Использование **SQLite** для быстрой настройки и работы.

##  Стек технологий
* PHP 8.2+
* Laravel
* SQLite
##  Доступные API Эндпоинты

| Метод  | Путь               | Описание                          |
| :----- | :----------------- | :-------------------------------- |
| **GET**    | `/api/tasks`       | Получить список всех задач        |
| **POST**   | `/api/tasks`       | Создать новую задачу              |
| **GET**    | `/api/tasks/{id}`  | Получить задачу по ID             |
| **PUT**    | `/api/tasks/{id}`  | Обновить существующую задачу      |
| **DELETE** | `/api/tasks/{id}`  | Удалить задачу                    |

##  Пример запроса (POST /api/tasks)

```json
{
  "title": "Learn Laravel",
  "description": "Complete test task",
  "status": "pending"
}
```

---

##  Пример ответа

```json
{
  "id": 1,
  "title": "Learn Laravel",
  "description": "Complete test task",
  "status": "pending",
  "created_at": "2026-04-30T12:00:00.000000Z",
  "updated_at": "2026-04-30T12:00:00.000000Z"
}
```
##  Установка и запуск

### 1. Клонировать репозиторий

```bash
git clone https://github.com/Minasian1/todo-api.git
cd todo-api
```

---

### 2. Установить зависимости

```bash
composer install
```

---

### 3. Настроить окружение

Скопировать `.env` файл:

```bash
cp .env.example .env
```

Сгенерировать ключ приложения:

```bash
php artisan key:generate
```

---

### 4. Настроить базу данных

Создать файл SQLite:

```bash
touch database/database.sqlite
```

В `.env`:

```
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

---

### 5. Запустить миграции (создание таблиц)

```bash
php artisan migrate
```

---

### 6. Запустить сервер

```bash
php artisan serve
```

API будет доступно по адресу:

```
http://127.0.0.1:8000/api/tasks
```
---
*Проект разработан в рамках технического задания на позицию Junior PHP Developer.*
