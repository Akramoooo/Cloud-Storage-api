# File Cloud Storage API

RESTful API для облачного хранения файлов и управления директориями с разграничением прав доступа (пользователи и администраторы). Проект позволяет пользователям загружать файлы, организовывать их по папкам и делиться доступом с другими участниками системы.

## Системные требования

Для успешного запуска проекта необходимы:

- PHP: версии 8.0, 8.1 или 8.2 (с расширениями pdo, pdo_mysql)
- MySQL: версии 8.0 или выше
- Веб-сервер: Apache (с включенным mod_rewrite)

## Инструкция по установке

1. Клонировать репозиторий с проектом

2. Установить зависимости Composer:

   ```bash
   composer install
   ```

3. Настроить базу данных:
   - Создать чистую базу данных в MySQL.
   - Импортировать структуру таблиц и тестовые данные из SQL файлаа.

4. Настроить конфигурационный файл:
   - Создать файл конфигурации подключения к БД (в файле .env) и указать актуальные данные: хост, имя базы данных, пользователя и пароль.

5. Запустить через сервер xxamp или другие

#### Регистрация нового пользователя

- URL: `POST /register`
  ```json
  {
    "user_name": "ivan_ivanov",
    "email": "ivan@gmail.com",
    "pass": "password123"
  }
  ```

#### Авторизация (Вход)

- URL: `POST /login`
- body:
  ```json
  {
    "email": "ivan@example.com",
    "pass": "password123"
  }
  ```

#### Выход из системы

- URL: `GET /logout`

#### Запрос на восстановление пароля

- URL: `GET /reset_password/{email}`
- Пример: `GET /reset_password/ivan@example.com`

#### Получить список всех пользователей

- URL: `GET /users/list`

#### Получить данные пользователя по ID

- URL: `GET /users/get/{id}`
- Пример: `GET /users/get/2`

#### Поиск пользователя по Email

- URL: `GET /user/search/{email}`
- Пример: `GET /user/search/ivan@example.com`

#### Обновление данных текущего пользователя

- URL: `PUT /users/update`
- bodu:
  ```json
  {
    "user_name": "ivan_new_name",
    "email": "ivan_new@example.com"
  }
  ```

#### Получить список файлов пользователя

- URL: `GET /files/list`

#### Получить информацию о файле по ID

- URL: `GET /files/get/{id}`
- Пример: `GET /files/get/1`

#### Загрузка файла

- URL: `POST /files/add`
- Тип контента: `multipart/form-data`
- Параметры формы:
  - `file`: (Файл)
  - `folder_id`: 2 (Опционально, так как это ID папки для загрузки, а файл может быть в корне, без ID)

#### Переименование файла

- URL: `PUT /files/rename`
- body:
  ```json
  {
    "file_id": 1,
    "name": "Переименованный_файл"
  }
  ```

#### Удаление файла

- URL: `DELETE /files/remove/{id}`
- Пример: `DELETE /files/remove/1`

### Совместный доступ (File Sharing)

#### Получить список пользователей, у которых есть доступ к файлу

- URL: `GET /files/share/{id}`
- Пример: `GET /files/share/1`

#### Поделиться файлом с пользователем

- URL: `PUT /files/share/{id}/{user_id}`
- Пример: `PUT /files/share/1/3`

#### Закрыть доступ к файлу для пользователя

- URL: `DELETE /files/share/{id}/{user_id}`
- Пример: `DELETE /files/share/1/3`

#### Создать новую папку

- URL: `POST /directories/add`
- body:
  ```json
  {
    "folder_name": "Документы",
    "parent_folder_id": null
  }
  ```

#### Переименовать папку

- URL: `PUT /directories/rename`
- body:
  ```json
  {
    "folder_id": 1,
    "name": "Архив 2026"
  }
  ```

#### Получить содержимое папки по ID

- URL: `GET /directories/get/{id}`
- Пример: `GET /directories/get/1`

#### Удалить папку

- URL: `DELETE /directories/delete/{id}`
- Пример: `DELETE /directories/delete/1`

### Панель администратора (AdminMiddleware)

#### Список всех пользователей в системе

- URL: `GET /admin/users/list`
- Тело запроса: Отсутствует

#### Просмотр любого пользователя по ID

- URL: `GET /admin/users/get/{id}`
- Пример: `GET /admin/users/get/2`

#### Редактирование профиля/роли любого пользователя

- URL: `PUT /admin/users/update/{id}`
- Пример: `PUT /admin/users/update/2`
- body:
  ```json
  {
    "user_name": "ivan_ivanov",
    "user_role": "admin"
  }
  ```

#### Удаление пользователя из системы

- URL: `DELETE /admin/users/delete/{id}`
- Пример: `DELETE /admin/users/delete/2`
